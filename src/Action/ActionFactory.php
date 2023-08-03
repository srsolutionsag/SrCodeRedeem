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
