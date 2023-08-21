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

namespace srag\Plugins\SrCodeRedeem\Revoke;

use srag\Plugins\SrCodeRedeem\BasePerformer;
use srag\Plugins\SrCodeRedeem\Token\Token;
use srag\Plugins\SrCodeRedeem\Result\ResultCollection;
use srag\Plugins\SrCodeRedeem\Result\Result;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RevokePerformer extends BasePerformer
{
    protected $dry_run = true;

    public function __construct(bool $dry_run)
    {
        parent::__construct();
        $this->dry_run = $dry_run;
    }

    /**
     * @param \srag\Plugins\SrCodeRedeem\Token\TokenAssignment $assignment
     * @param Token                                            $token
     * @param \srag\Plugins\SrCodeRedeem\Action\Action         $action
     * @return void
     */
    protected function handleSupersedingActions(
        \srag\Plugins\SrCodeRedeem\Token\TokenAssignment $assignment,
        Token $token,
        \srag\Plugins\SrCodeRedeem\Action\Action $action
    ) : void {
        foreach ($this->token_repository->getTokenForUser($assignment->getUserId()) as $other_token) {
            if ($other_token == $token) { // must be == at the moment
                continue; // we do not need the same token again
            }
            $other_assignment = $this->token_repository->getAssignment($other_token);
            if ($other_assignment === null) {
                continue;
            }
            foreach ($this->action_repository->getAssignments($other_token->getId()) as $other_action) {
                // we only want to check the same action type
                if ($other_action->getType() !== $action->getType()) {
                    continue;
                }
                $other_revoke_scheme = $this->revoke_scheme_repository->getAssignment($other_action->getId());
                // we only want to check if the other revoke scheme is not expired yet
                if ($this->expiry_date->hasExpired($other_revoke_scheme, $other_assignment->getRedeemedAt())) {
                    continue;
                }
                $compute_option = $action->calculateOptionsForRevert($other_action->getOptions());
                $action->getOptions()->importDataAsArray($compute_option->exportDataAsArray());
            }
        }
    }

    public function setDryRun(bool $dry_run) : void
    {
        $this->dry_run = $dry_run;
    }

    public function revoke(Token $token) : ResultCollection
    {
        $result_collection = new ResultCollection();

        $assignment = $this->token_repository->getAssignment($token);
        if ($assignment === null) {
            $result_collection->add(Result::failure($this->translator->txt('token_not_assigned')));
            return $result_collection;
        }

        foreach ($this->action_repository->getAssignments($token->getId()) as $action) {
            $revoke_scheme = $this->revoke_scheme_repository->getAssignment($action->getId());
            // double check, this has already been checked in the repository. but better twice than never
            if (!$this->dry_run && !$this->expiry_date->hasExpired($revoke_scheme, $assignment->getRedeemedAt())) {
                $result_collection->add(Result::failure($this->translator->txt('scheme_not_expired')));
                continue;
            }
            // if a action can be superseeded, we ask all tokens assignments for the same user and action-type to merge/diff their options
            if ($action->canBeSuperSeded()) {
                $this->handleSupersedingActions($assignment, $token, $action);
            }

            $handler = $this->handler_factory->getHandlerForAction($action);
            $result = $handler->revert($action, $assignment->getUserId(), $this->translator, $this->dry_run);
            $result_collection->add($result);
            if (!$this->dry_run) {
                $this->action_repository->reverted($action, $assignment->getUserId(), $result);
            }
        }

        return $result_collection;
    }
}
