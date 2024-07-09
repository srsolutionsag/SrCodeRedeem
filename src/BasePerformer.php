<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem;

use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Action\Handler\Factory;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeExpiryDateComputer;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BasePerformer
{
    protected SchemeExpiryDateComputer $expiry_date;

    protected TokenRepository $token_repository;
    protected ActionRepository $action_repository;
    protected RevokeSchemeRepository $revoke_scheme_repository;
    protected Factory $handler_factory;
    protected \ilSrCrTranslator $translator;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->translator = $container->translator();
        $this->token_repository = $container->repositories()->tokens();
        $this->action_repository = $container->repositories()->actions();
        $this->revoke_scheme_repository = $container->repositories()->revokeSchemes();
        $this->handler_factory = $container->handlerFactory();
        $this->expiry_date = new SchemeExpiryDateComputer();
    }
}
