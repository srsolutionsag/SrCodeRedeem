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

use srag\Plugins\SrCodeRedeem\Action\Handler\ActionHandler;
use srag\Plugins\SrCodeRedeem\Action\Action;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Translator;
use srag\Plugins\SrCodeRedeem\Result\Result;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class AssignRolesHandler implements ActionHandler
{
    /**
     * @var \ilRbacReview
     */
    private $rbac_review;
    /**
     * @var \ilRbacAdmin
     */
    private $rbac_admin;

    public function __construct(Container $container)
    {
        $this->rbac_review = $container->dic()->rbac()->review();
        $this->rbac_admin = $container->dic()->rbac()->admin();
    }

    private function checkAction(Action $action) : bool
    {
        return $action instanceof AssignRolesAction
            && $action->getOptions() instanceof AssignRolesOptions;
    }

    public function perform(Action $action, int $for_user_id, Translator $translator) : Result
    {
        if (!$this->checkAction($action)) {
            return Result::failure('Wrong action type');
        }
        foreach ($action->getOptions()->getRoleIds() as $role_id) {
            if ($this->rbac_review->isAssigned($for_user_id, $role_id)) {
                continue;
            }
            $this->rbac_admin->assignUser($role_id, $for_user_id);
        }
        return Result::success(
            $translator->txt('action_assign_roles_success') . ': ' .
            $action->getOptions()->getAsPresentationString()
        );
    }

    public function revert(
        Action $action,
        int $for_user_id,
        Translator $translator,
        bool $dry_run
    ) : Result {
        if (!$this->checkAction($action)) {
            return Result::failure('Wrong action type');
        }
        foreach ($action->getOptions()->getRoleIds() as $role_id) {
            if (!$this->rbac_review->isAssigned($for_user_id, $role_id)) {
                continue;
            }
            if (!$dry_run) {
                $this->rbac_admin->deassignUser($role_id, $for_user_id);
            }
        }
        return Result::success(
            $translator->txt('action_assign_roles_success_revert') . ': ' .
            $action->getOptions()->getAsPresentationString()
        );
    }
}
