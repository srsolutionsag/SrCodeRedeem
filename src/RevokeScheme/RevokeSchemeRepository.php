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

namespace srag\Plugins\SrCodeRedeem\RevokeScheme;

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Helper\Serializer;
use srag\Plugins\SrCodeRedeem\Action\Action;
use srag\Plugins\SrCodeRedeem\Repository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\Infinite\Infinite;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate\RelativeDate;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class RevokeSchemeRepository implements Repository
{
    public const TABLE_NAME = 'srcr_revoke';
    public const TABLE_NAME_ASSIGNMENT = 'srcr_revoke_assignment';
    /**
     * @var \ilDBInterface
     */
    private $db;
    /**
     * @var RevokeSchemeFactory
     */
    private $revoke_scheme_factory;
    /**
     * @var Serializer
     */
    private $serializer;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->db = $container->dic()->database();
        $this->revoke_scheme_factory = new RevokeSchemeFactory();
        $this->serializer = new Serializer();
    }



    public function blank() : RevokeScheme
    {
        return new RelativeDate(); // this is the default
    }

    public function store(RevokeScheme $scheme) : RevokeScheme
    {
        if ($scheme->getId() === null) {
            return $this->insert($scheme);
        }
        return $this->update($scheme);
    }

    private function insert(RevokeScheme $scheme) : RevokeScheme
    {
        $next_id = (int) $this->db->nextId(self::TABLE_NAME);
        $this->db->insert(
            self::TABLE_NAME,
            [
                'id' => ['integer', $next_id],
                'scheme_type' => ['integer', $scheme->getType()],
                'data' => ['text', $scheme->exportToString()]
            ]
        );
        return $scheme->withId($next_id);
    }

    private function update(RevokeScheme $scheme) : RevokeScheme
    {
        $this->db->update(
            self::TABLE_NAME,
            [
                'scheme_type' => ['integer', $scheme->getType()],
                'data' => ['text', $scheme->exportToString()]
            ],
            ['id' => ['integer', $scheme->getId()]]
        );
        return $scheme;
    }

    public function assign(RevokeScheme $revoke_scheme, Action $action) : void
    {
        if ($this->isAssigned($revoke_scheme, $action)) {
            return;
        }

        $this->db->insert(
            self::TABLE_NAME_ASSIGNMENT,
            [
                'revoke_scheme_id' => ['integer', $revoke_scheme->getId()],
                'action_id' => ['integer', $action->getId()]
            ]
        );
    }

    private function isAssigned(RevokeScheme $revoke_scheme, Action $action) : bool
    {
        $query = 'SELECT * FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE revoke_scheme_id = %s AND action_id = %s';
        return $this->db->queryF(
            $query,
            ['integer', 'integer'],
            [$revoke_scheme->getId(), $action->getId()]
        )->numRows() > 0;
    }

    public function divestAll(Action $action) : void
    {
        foreach ($this->getAssignments($action->getId()) as $revoke_scheme) {
            $this->divest($revoke_scheme, $action);
        }
    }

    public function divest(RevokeScheme $revoke_scheme, Action $action) : void
    {
        $this->db->manipulateF(
            'DELETE FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE revoke_scheme_id = %s AND action_id = %s',
            ['integer', 'integer'],
            [$revoke_scheme->getId(), $action->getId()]
        );
    }

    private function getAssignments(int $action_id) : array
    {
        $query = 'SELECT * FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE action_id = %s';
        $result = $this->db->queryF(
            $query,
            ['integer'],
            [$action_id]
        );
        $assignments = [];
        while ($row = $this->db->fetchAssoc($result)) {
            $assignments[] = $this->get((int) $row['revoke_scheme_id']);
        }
        return $assignments;
    }

    public function getAssignment(int $action_id) : RevokeScheme
    {
        return $this->getAssignments($action_id)[0] ?? new Infinite();
    }

    private function get(int $scheme_id) : ?RevokeScheme
    {
        $query = 'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = %s';
        $result = $this->db->queryF(
            $query,
            ['integer'],
            [$scheme_id]
        );
        $row = $this->db->fetchAssoc($result);
        if ($row === null) {
            return null;
        }
        return $this->fromDbRow($row);
    }

    private function fromDbRow(array $row) : RevokeScheme
    {
        return $this->revoke_scheme_factory->createBySchemeType(
            (int) $row['scheme_type'],
            $this->serializer->unserialize($row['data'])
        )->withId((int) $row['id']);
    }
}
