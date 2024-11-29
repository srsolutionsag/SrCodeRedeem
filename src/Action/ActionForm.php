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

use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesAction;
use ILIAS\UI\Component\Input\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ActionForm extends BaseForm
{
    private ActionRepository $action_repository;
    private Action $action;

    public function __construct(
        ?Action $action = null,
        ?string $form_action = null,
        ?string $title = null
    ) {
        parent::__construct($form_action, $title);
        $this->action_repository = $this->getFormDependencies()->container()->repositories()->actions();
        $this->action = $action ?? $this->action_repository->blank();
        $this->title = $title ?? $this->getFormDependencies()->translator()->txt('action');
    }

    public function asFormElement(): Input
    {
        $assign_roles = new AssignRolesAction();

        return $this->fieldFactory()
                    ->switchableGroup(
                        [
                            $assign_roles->getType() => $assign_roles->asFormElement()->withAdditionalTransformation(
                                $this->createCustomTrafo(function ($data): void {
                                    $this->action = $data;
                                })
                            )
                        ],
                        $this->translator()->txt('action'),
                        $this->translator()->txt('action_byline')
                    )
                    ->withValue($this->action->getType())
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($data): Action {
                            return $this->action; // FSX remove
                            return $this->action_repository->store($this->action);
                        })
                    );
    }
}
