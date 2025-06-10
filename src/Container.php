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

use srag\Plugins\SrCodeRedeem\Action\Handler\Factory;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemPerformer;
use srag\Plugins\SrCodeRedeem\Action\ActionFactory;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeFactory;
use srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer;
use srag\Plugins\SrCodeRedeem\Config\Config;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Container extends \Pimple\Container
{
    public static function getInstance(?\ilSrCodeRedeemPlugin $plugin = null): Container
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

        $plugin ??= \ilSrCodeRedeemPlugin::getInstance();

        $container['plugin'] = fn(): ?\ilSrCodeRedeemPlugin => $plugin;

        $container['translator'] = fn(): Translator => new \ilSrCrTranslator();

        $container['origin'] = fn(): int => \ilSrCodeRedeemDispatcherGUI::getOriginType();

        $container['access_handler'] = fn(): \ilSrCrAccessHandler => new \ilSrCrAccessHandler(
            $DIC->rbac(),
            $DIC->user()
        );
        $container['tab_manager'] = fn(Container $c): \ilSrCrTabManager => new \ilSrCrTabManager(
            $c
        );

        $container['dic'] = fn(): \ILIAS\DI\Container => $DIC;

        $container['repositories'] = fn(): Repositories => new Repositories();

        $container['handler_factory'] = fn(): Factory => new Factory();

        $container['redeem_performer'] = fn(): RedeemPerformer => new RedeemPerformer();
        $container['revoke_performer'] = fn(): RevokePerformer => new RevokePerformer(true);

        $container['action_factory'] = fn(): ActionFactory => new ActionFactory();

        $container['revoke_scheme_factory'] = fn(): RevokeSchemeFactory => new RevokeSchemeFactory();
        $container['config'] = fn(): Config => new Config();

        parent::__construct($container);
    }

    public function tabManager(): \ilSrCrTabManager
    {
        return $this->offsetGet('tab_manager');
    }

    public function dic(): \ILIAS\DI\Container
    {
        return $this->offsetGet('dic');
    }

    public function origin(): int
    {
        return $this->offsetGet('origin');
    }

    public function config(): Config
    {
        return $this->offsetGet('config');
    }

    public function accessHandler(): \ilSrCrAccessHandler
    {
        return $this->offsetGet('access_handler');
    }

    public function translator(): \ilSrCrTranslator
    {
        return $this->offsetGet('translator');
    }

    public function repositories(): Repositories
    {
        return $this->offsetGet('repositories');
    }

    public function handlerFactory(): Factory
    {
        return $this->offsetGet('handler_factory');
    }

    public function redeemPerformer(): RedeemPerformer
    {
        return $this->offsetGet('redeem_performer');
    }

    public function revokePerformer(): RevokePerformer
    {
        return $this->offsetGet('revoke_performer');
    }

    public function actionFactory(): ActionFactory
    {
        return $this->offsetGet('action_factory');
    }

    public function revokeSchemeFactory(): RevokeSchemeFactory
    {
        return $this->offsetGet('revoke_scheme_factory');
    }
}
