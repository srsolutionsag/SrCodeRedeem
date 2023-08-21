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

namespace srag\Plugins\SrCodeRedeem\Action\AssignRoles;

use srag\Plugins\SrCodeRedeem\Action\BaseAction;
use srag\Plugins\SrCodeRedeem\Action\Type;
use srag\Plugins\SrCodeRedeem\Action\ActionOptions;
use ILIAS\UI\Component\Input\Field\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class AssignRolesAction extends BaseAction
{

    /**
     * @var AssignRolesOptions
     */
    private $options;

    public function __construct()
    {
        $this->options = new AssignRolesOptions();
    }

    public function getType() : int
    {
        return Type::ASSIGN_ROLES;
    }

    public function getOptions() : ActionOptions
    {
        return $this->options;
    }

    protected function handleData(array $data) : void
    {
        //
    }

    public function canBeSuperSeded() : bool
    {
        return true;
    }

    public function calculateOptionsForRevert(ActionOptions $option_of_superseding_action) : ActionOptions
    {
        if (!$option_of_superseding_action instanceof AssignRolesOptions) {
            return $this->options;
        }

        // return options with only diff to $option_of_superseding_action role_ids
        $this_role_ids = $this->options->getRoleIds();
        $superseding_role_ids = $option_of_superseding_action->getRoleIds();
        $role_ids = array_diff($this_role_ids, $superseding_role_ids);

        $assign_roles_options = new AssignRolesOptions();
        $assign_roles_options->importDataAsArray(['role_ids' => $role_ids]);

        return $assign_roles_options;
    }

    public function asFormElement() : Input
    {
        return $this->fieldFactory()
                    ->group(
                        [$this->options->asFormElement()],
                        $this->translator()->txt('action_' . $this->getType())
                    )
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($v) {
                            return $this;
                        })
                    );
    }
}
