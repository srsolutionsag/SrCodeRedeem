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

namespace srag\Plugins\SrCodeRedeem\Action;

use srag\Plugins\SrCodeRedeem\Token\Token;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Helper\Serializer;
use srag\Plugins\SrCodeRedeem\Repository;
use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesAction;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Result\Result;
use srag\Plugins\SrCodeRedeem\Token\TokenRepository;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class ActionRepository implements Repository
{
    public const TABLE_NAME = 'srcr_action';
    public const TABLE_NAME_ASSIGNMENT = 'srcr_action_assignment';
    public const TABLE_NAME_LOG = 'srcr_action_log';
    const PERFORMED = 1;
    const REVERTED = 2;
    /**
     * @var \ilDBInterface
     */
    private $db;
    /**
     * @var ActionFactory
     */
    private $action_factory;
    /**
     * @var Serializer
     */
    private $serializer;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->db = $container->dic()->database();
        $this->action_factory = new ActionFactory();
        $this->serializer = new Serializer();
    }

    public function blank() : Action
    {
        return new AssignRolesAction(); // this is the default action
    }

    public function store(Action $action) : Action
    {
        if ($action->getId() === null) {
            return $this->insert($action);
        }

        return $this->update($action);
    }

    private function insert(Action $action) : Action
    {
        $next_id = (int) $this->db->nextId(self::TABLE_NAME);
        $this->db->insert(
            self::TABLE_NAME,
            [
                'id' => ['integer', $next_id],
                'action_type' => ['integer', $action->getType()],
                'data' => ['text', $action->exportToString()]
            ]
        );
        return $action->withId($next_id);
    }

    private function update(Action $action) : Action
    {
        $this->db->update(
            self::TABLE_NAME,
            [
                'action_type' => ['integer', $action->getType()],
                'data' => ['text', $action->exportToString()]
            ],
            [
                'id' => ['integer', $action->getId()]
            ]
        );
        return $action;
    }

    public function assign(Token $token, Action $action) : void
    {
        $this->db->insert(
            self::TABLE_NAME_ASSIGNMENT,
            [
                'token_id' => ['integer', $token->getId()],
                'action_id' => ['integer', $action->getId()]
            ]
        );
    }

    public function divest(
        Token $token,
        Action $action,
        RevokeSchemeRepository $revoke_scheme_repository
    ) : void {
        $revoke_scheme = $revoke_scheme_repository->getAssignment($action->getId());
        $revoke_scheme_repository->divest($revoke_scheme, $action);

        $this->db->manipulateF(
            'DELETE FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE token_id = %s AND action_id = %s',
            ['integer', 'integer'],
            [$token->getId(), $action->getId()]
        );
    }

    public function divestAll(
        Token $token,
        RevokeSchemeRepository $revoke_scheme_repository
    ) : void {
        foreach ($this->getAssignments($token->getId()) as $action) {
            $this->divest($token, $action, $revoke_scheme_repository);
        }
    }

    /**
     * @return Action[]
     */
    public function getAssignments(int $token_id) : array
    {
        // read assignment
        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME_ASSIGNMENT . ' WHERE token_id = %s',
            ['integer'],
            [$token_id]
        );
        $actions = [];
        while ($row = $this->db->fetchAssoc($result)) {
            $action = $this->get((int) $row['action_id']);
            if ($action !== null) {
                $actions[$action->getId()] = $action;
            }
        }
        return $actions;
    }

    public function get(int $action_id) : ?Action
    {
        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME . ' WHERE id = %s',
            ['integer'],
            [$action_id]
        );
        $row = $this->db->fetchAssoc($result);
        if ($row === null) {
            return null;
        }

        return $this->fromDbRow($row);
    }

    private function fromDbRow(array $row) : Action
    {
        return $this->action_factory->createByActionType(
            (int) $row['action_type'],
            $this->serializer->unserialize($row['data'])
        )->withId((int) $row['id']);
    }

    public function performed(Action $action, int $for_user_id, Result $result) : void
    {
        try {
            $this->db->insert(
                self::TABLE_NAME_LOG,
                [
                    'type' => ['integer', self::PERFORMED],
                    'action_id' => ['integer', $action->getId()],
                    'user_id' => ['integer', $for_user_id],
                    'performed' => ['timestamp', (new \DateTimeImmutable())->format(DATE_ATOM)],
                    'status' => ['integer', $result->getStatus()],
                    'message' => ['text', $result->getSummary()]
                ]
            );
        } catch (\Throwable $t) {
            // ignore
        }
    }

    public function reverted(Action $action, int $for_user_id, Result $result) : void
    {
        try {
            $this->db->insert(
                self::TABLE_NAME_LOG,
                [
                    'type' => ['integer', self::REVERTED],
                    'action_id' => ['integer', $action->getId()],
                    'user_id' => ['integer', $for_user_id],
                    'performed' => ['timestamp', (new \DateTimeImmutable())->format(DATE_ATOM)],
                    'status' => ['integer', $result->getStatus()],
                    'message' => ['text', $result->getSummary()]
                ]
            );
        } catch (\Throwable $t) {
            // ignore
        }
    }

    private function hasBeenReverted(Action $action, int $for_user_id) : bool
    {
        $result = $this->db->queryF(
            'SELECT * FROM ' . self::TABLE_NAME_LOG . ' WHERE type = %s AND action_id = %s AND user_id = %s AND status = %s',
            ['integer', 'integer', 'integer', 'integer'],
            [self::REVERTED, $action->getId(), $for_user_id, Result::SUCCESS]
        );
        $row = $this->db->fetchAssoc($result);
        return $row !== null;
    }

    /**
     * @return \Generator|ActionRevertDTO[]
     */
    public function getActionsToRevertNow(
        TokenRepository $token_repository,
        RevokeSchemeRepository $revoke_scheme_repository,
        \DateTimeImmutable $timestamp_to_compare = null
    ) : \Generator {
        $timestamp_to_compare = $timestamp_to_compare ?? new \DateTimeImmutable();
        foreach ($token_repository->getAllAssignments() as $assignment) {
            $token = $token_repository->get($assignment->getTokenId());
            if ($token === null) {
                continue;
            }
            foreach ($this->getAssignments($token->getId()) as $action) {
                if ($this->hasBeenReverted($action, $assignment->getUserId())) {
                    continue;
                }
                $revoke_scheme = $revoke_scheme_repository->getAssignment($action->getId());
                if ($revoke_scheme->computeExpiryDate($assignment->getRedeemedAt()) <= $timestamp_to_compare) {
                    yield new ActionRevertDTO(
                        $token,
                        $assignment,
                        $action,
                        $revoke_scheme
                    );
                }
            }
        }
    }
}
