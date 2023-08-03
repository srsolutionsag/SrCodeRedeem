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

use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesAction;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ActionForm extends BaseForm
{
    /**
     * @var ActionRepository
     */
    private $action_repository;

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
                                $this->createCustomTrafo(function ($data) {
                                    $this->action = $data;
                                })
                            )
                        ],
                        $this->translator()->txt('action'),
                        $this->translator()->txt('action_byline')
                    )
                    ->withValue($this->action->getType())
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($data) {
                            return $this->action; // FSX remove
                            return $this->action_repository->store($this->action);
                        })
                    );
    }
}
