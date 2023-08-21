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
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem;

use srag\Plugins\SrCodeRedeem\Action\Handler\Factory;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemPerformer;
use srag\Plugins\SrCodeRedeem\Action\ActionFactory;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeFactory;
use srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Container extends \Pimple\Container
{
    public static function getInstance(?\ilSrCodeRedeemPlugin $plugin = null) : Container
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new Container($plugin);
        }

        return $instance;
    }

    private function __construct(?\ilSrCodeRedeemPlugin $plugin = null)
    {
        global $DIC;

        $plugin = $plugin ?? \ilSrCodeRedeemPlugin::getInstance();

        $container['plugin'] = function () use ($plugin) : ?\ilSrCodeRedeemPlugin {
            return $plugin;
        };

        $container['translator'] = function () use ($DIC) : Translator {
            return new \ilSrCrTranslator();
        };

        $container['origin'] = function () use ($DIC) : int {
            return \ilSrCodeRedeemDispatcherGUI::getOriginType();
        };

        $container['access_handler'] = function () use ($DIC) : \ilSrCrAccessHandler {
            return new \ilSrCrAccessHandler(
                $DIC->rbac(),
                $DIC->user()
            );
        };
        $container['tab_manager'] = function (Container $c) use ($DIC) : \ilSrCrTabManager {
            return new \ilSrCrTabManager(
                $c
            );
        };

        $container['dic'] = function () use ($DIC) : \ILIAS\DI\Container {
            return $DIC;
        };

        $container['repositories'] = function () : Repositories {
            return new Repositories();
        };

        $container['handler_factory'] = function () : Factory {
            return new Factory();
        };

        $container['redeem_performer'] = function () : RedeemPerformer {
            return new RedeemPerformer();
        };
        $container['revoke_performer'] = function () : RevokePerformer {
            return new RevokePerformer(true);
        };

        $container['action_factory'] = function () : ActionFactory {
            return new ActionFactory();
        };

        $container['revoke_scheme_factory'] = function () : RevokeSchemeFactory {
            return new RevokeSchemeFactory();
        };

        parent::__construct($container);
    }

    public function tabManager() : \ilSrCrTabManager
    {
        return $this->offsetGet('tab_manager');
    }

    public function dic() : \ILIAS\DI\Container
    {
        return $this->offsetGet('dic');
    }

    public function origin() : int
    {
        return $this->offsetGet('origin');
    }

    public function config() : Configs
    {
        return $this->offsetGet('config');
    }

    public function accessHandler() : \ilSrCrAccessHandler
    {
        return $this->offsetGet('access_handler');
    }

    public function translator() : \ilSrCrTranslator
    {
        return $this->offsetGet('translator');
    }

    public function repositories() : Repositories
    {
        return $this->offsetGet('repositories');
    }

    public function handlerFactory() : Factory
    {
        return $this->offsetGet('handler_factory');
    }

    public function redeemPerformer() : RedeemPerformer
    {
        return $this->offsetGet('redeem_performer');
    }

    public function revokePerformer() : RevokePerformer
    {
        return $this->offsetGet('revoke_performer');
    }

    public function actionFactory() : ActionFactory
    {
        return $this->offsetGet('action_factory');
    }

    public function revokeSchemeFactory() : RevokeSchemeFactory
    {
        return $this->offsetGet('revoke_scheme_factory');
    }
}
