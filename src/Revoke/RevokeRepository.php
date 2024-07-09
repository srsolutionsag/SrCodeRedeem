<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Revoke;

use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeExpiryDateComputer;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RevokeRepository
{
    private TokenRepository $token_repository;
    private ActionRepository $action_repository;
    private RevokeSchemeRepository $revoke_scheme_repository;
    private SchemeExpiryDateComputer $expiry_date;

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
