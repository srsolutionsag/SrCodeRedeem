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

namespace srag\Plugins\SrCodeRedeem\Redeem;

use srag\Plugins\SrCodeRedeem\Token\Token;
use srag\Plugins\SrCodeRedeem\BasePerformer;
use srag\Plugins\SrCodeRedeem\Result\ResultCollection;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RedeemPerformer extends BasePerformer
{
    public function redeem(Token $token, int $for_user_id): ResultCollection
    {
        $now = new \DateTimeImmutable();
        $result_collection = new ResultCollection();

        // check token
        if (!$this->token_repository->isValidToken($token)) {
            throw new \InvalidArgumentException('Token is not valid');
        }

        // loop and perform actions
        foreach ($this->action_repository->getAssignments($token->getId()) as $action) {
            // check revoke scheme
            $revoke_scheme = $this->revoke_scheme_repository->getAssignment($action->getId());
            $expiry_date = $revoke_scheme->computeExpiryDate($now);
            if ($expiry_date <= $now) {
                throw new \RuntimeException('Cannot perform action since the revoke scheme has already expired');
            }

            $handler = $this->handler_factory->getHandlerForAction($action);
            $result = $handler->perform(
                $action,
                $for_user_id,
                $this->translator
            );
            if ($result->hasSucceeded()) {
                // we should move that to the handlers as well...
                $result->withDate(
                    $expiry_date,
                    " ({$this->translator->txt('until')} ",
                    ')'
                );
            }
            $this->action_repository->performed($action, $for_user_id, $result);
            $result_collection->add($result);
        }

        $this->token_repository->redeem(
            $token,
            $for_user_id
        );

        return $result_collection;
    }
}
