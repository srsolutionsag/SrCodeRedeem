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

namespace srag\Plugins\SrCodeRedeem;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeExpiryDateComputer;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BasePerformer
{
    /**
     * @var SchemeExpiryDateComputer
     */
    protected $expiry_date;

    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    protected $token_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionRepository
     */
    protected $action_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository
     */
    protected $revoke_scheme_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\Handler\Factory
     */
    protected $handler_factory;
    /**
     * @var \ilSrCrTranslator
     */
    protected $translator;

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
