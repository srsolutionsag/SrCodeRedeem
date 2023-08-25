<?php

/**
 * This file is part of ILIAS, a powerful learning management system
 * published by ILIAS open source e-Learning e.V.
 *
 * ILIAS is licensed with the GPL-3.0,
 * see https://www.gnu.org/licenses/gpl-3.0.en.html
 * You should have received a copy of said license along with the
 * source code, too.
 *
 * If this is not the case or you just want to try ILIAS, you'll find
 * us at:
 * https://www.ilias.de
 * https://github.com/ILIAS-eLearning
 */

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Token;

use srag\Plugins\SrCodeRedeem\Repository;
use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Batch\BatchRepository;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 * @internal
 */
class TokenRepository implements Repository
{
    public const TABLE_NAME = 'srcr_token';
    public const TABLE_NAME_ASSIGNMENT = 'srcr_token_assignment';
    /**
     * @var \ilObjUser
     */
    private $user;
    /**
     * @var \ilDBInterface
     */
    private $db;
    /**
     * @var CoreLikeTokenStringGenerator
     */
    private $generator;
    /**
     * @var array
     */
    private $id_cache = [];

    public function __construct()
    {
        $container = Container::getInstance();
        $this->user = $container->dic()->user();
        $this->db = $container->dic()->database();
        $this->generator = new CoreLikeTokenStringGenerator();
    }

    public function isRedeemed(Token $token) : bool
    {
        $assignment = $this->getAssignment($token);
        return $assignment !== null && $assignment->isRedeemed();
    }

    public function isAssigned(Token $token) : bool
    {
        return $this->getAssignment($token) !== null;
    }

    public function getAllAssignments() : \Generator
    {
        $result = $this->db->query('SELECT * FROM ' . self::TABLE_NAME_ASSIGNMENT);
        while ($row = $this->db->fetchAssoc($result)) {
            yield new TokenAssignment(
                (int) $row['token_id'],
                (int) $row['user_id'],
                new \DatetimeImmutable($row['redeemed'])
            );
        }
    }

    private function getAssignments(Token $token) : array
    {
        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE token_id = %s',
            ['integer'],
            [$token->getId()]
        );
        $assignments = [];
        while ($row = $this->db->fetchAssoc($result)) {
            $assignments[] = new TokenAssignment(
                $token->getId(),
                (int) $row['user_id'],
                new \DatetimeImmutable($row['redeemed'])
            );
        }
        return $assignments;
    }

    public function getAssignment(Token $token) : ?TokenAssignment
    {
        return $this->getAssignments($token)[0] ?? null;
    }

    private function fromDbRow($row) : Token
    {
        return new Token(
            (int) $row['id'],
            $row['token'],
            new \DateTimeImmutable($row['created']),
            (int) $row['created_by'],
            new \DateTimeImmutable($row['modified']),
            (int) $row['updated_by']
        );
    }

    public function get(int $token_id) : ?Token
    {
        if (isset($this->id_cache[$token_id])) {
            return $this->id_cache[$token_id];
        }

        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = %s',
            ['integer'],
            [$token_id]
        );
        $row = $this->db->fetchAssoc($result);
        if ($row === null) {
            return null;
        }
        return $this->id_cache[$token_id] = $this->fromDbRow($row);
    }

    public function hasTokenString(string $token_string) : bool
    {
        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME . ' WHERE token = %s',
            ['text'],
            [$token_string]
        );
        return $this->db->numRows($result) > 0;
    }

    public function blank() : Token
    {
        do {
            $token_string = $this->generator->generate();
        } while ($this->hasTokenString($token_string));

        $now = new \DateTimeImmutable();
        $user_id = $this->user->getId();

        return new Token(
            null,
            $token_string,
            $now,
            $user_id,
            $now,
            $user_id
        );
    }

    public function new(string $token_string) : Token
    {
        if ($this->hasTokenString($token_string)) {
            throw new \InvalidArgumentException('Token string already exists');
        }
        $now = new \DateTimeImmutable();
        $user_id = $this->user->getId();

        return new Token(
            null,
            $token_string,
            $now,
            $user_id,
            $now,
            $user_id
        );
    }

    public function store(Token $token) : Token
    {
        if ($token->getId() === null) {
            return $this->insert($token);
        }
        return $this->update($token);
    }

    private function update(Token $token) : Token
    {
        $this->db->update(
            self::TABLE_NAME,
            [
                'token' => $token->getToken(),
                'created' => $token->getCreated()->format(DATE_ATOM),
                'createad_by' => $token->getCreatedBy(),
                'modified' => $token->getModified()->format(DATE_ATOM),
                'modified_by' => $token->getModifiedBy(),
            ],
            [
                'id' => $token->getId(),
            ]
        );
        return $token;
    }

    private function insert(Token $token) : Token
    {
        $next_id = (int) $this->db->nextId(self::TABLE_NAME);
        $this->db->insert(
            self::TABLE_NAME,
            [
                'id' => ['integer', $next_id],
                'token' => ['text', $token->getToken()],
                'created' => ['timestamp', $token->getCreated()->format(DATE_ATOM)],
                'created_by' => ['integer', $token->getCreatedBy()],
                'modified' => ['timestamp', $token->getModified()->format(DATE_ATOM)],
                'modified_by' => ['integer', $token->getModifiedBy()],
            ]
        );
        return $token->withId($next_id);
    }

    public function getByTokenString(string $token_string) : ?Token
    {
        $result = $this->db->queryF(
            'SELECT id FROM ' . self::TABLE_NAME . ' WHERE token = %s',
            ['text'],
            [$token_string]
        );
        $row = $this->db->fetchAssoc($result);
        if ($row === null) {
            return null;
        }
        return $this->get((int) $row['id']);
    }

    public function isValidTokenString(string $token) : bool
    {
        $token = $this->getByTokenString($token);
        if ($token === null) {
            return false;
        }
        return $this->isValidToken($token);
    }

    public function isValidToken(Token $token) : bool
    {
        if ($token->getId() === null) {
            return false;
        }
        if ($this->isAssigned($token)) {
            return false;
        }
        if ($this->isRedeemed($token)) {
            return false;
        }
        return true;
    }

    public function redeem(
        Token $token,
        int $for_user_id
    ) : void {
        $this->db->insert(
            self::TABLE_NAME_ASSIGNMENT,
            [
                'token_id' => ['integer', $token->getId()],
                'user_id' => ['integer', $for_user_id],
                'redeemed' => ['timestamp', (new \DateTimeImmutable())->format(DATE_ATOM)],
            ]
        );
    }

    public function delete(
        Token $token,
        BatchRepository $batch_repository,
        ActionRepository $action_repository,
        RevokeSchemeRepository $revoke_scheme_repository
    ) : void {
        $batch_repository->diverst($token);
        $action_repository->divestAll($token, $revoke_scheme_repository);

        $this->db->manipulateF(
            'DELETE FROM ' . self::TABLE_NAME . ' WHERE id = %s',
            ['integer'],
            [$token->getId()]
        );
    }

    /**
     * @return \Generator|Token[]
     */
    public function getTokenForUser(int $user_id) : \Generator
    {
        $result = $this->db->queryF(
            'SELECT token_id FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE user_id = %s',
            ['integer'],
            [$user_id]
        );
        while ($row = $this->db->fetchAssoc($result)) {
            yield $this->get((int) $row['token_id']);
        }
    }
}
