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
    public function revoke(Token $token): ResultCollection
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
            if (!$this->expiry_date->hasExpired($revoke_scheme, $assignment->getRedeemedAt())) {
                $result_collection->add(Result::failure($this->translator->txt('scheme_not_expired')));
                continue;
            }
            $handler = $this->handler_factory->getHandlerForAction($action);
            $result = $handler->revert($action, $assignment->getUserId(), $this->translator);
            $result_collection->add($result);
            $this->action_repository->reverted($action, $assignment->getUserId(), $result);
        }

        return $result_collection;
    }
}
