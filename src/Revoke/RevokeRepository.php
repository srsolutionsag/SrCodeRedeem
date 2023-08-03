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

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeExpiryDateComputer;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RevokeRepository
{

    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    private $token_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionRepository
     */
    private $action_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository
     */
    private $revoke_scheme_repository;
    /**
     * @var SchemeExpiryDateComputer
     */
    private $expiry_date;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->token_repository = $container->repositories()->tokens();
        $this->action_repository = $container->repositories()->actions();
        $this->revoke_scheme_repository = $container->repositories()->revokeSchemes();
        $this->expiry_date = new SchemeExpiryDateComputer();
    }

    public function getTokensToRevoke(): \Generator
    {
        $now = new \DateTimeImmutable();
        $tokens = $this->token_repository->getUnrevokedTokens();
        foreach ($tokens as $token) {
            foreach ($this->action_repository->getAssignments($token) as $action) {
                $revoke_scheme = $this->revoke_scheme_repository->getByAction($action);
                if ($this->expiry_date->hasExpired($revoke_scheme, $token->getRedeemed())) {
                    yield $token;
                }
            }
        }
    }
}
