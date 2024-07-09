<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action;

use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesAction;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class ActionFactory
{
    public function createByActionType(int $action_type, array $options): Action
    {
        switch ($action_type) {
            case Type::ASSIGN_ROLES:
                $action = new AssignRolesAction();
                $action->importData($options);
                return $action;
            default:
                throw new \InvalidArgumentException("Unknown action type: $action_type");
        }
    }
}
