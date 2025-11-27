<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\GlobalScreen;

use ILIAS\GlobalScreen\Scope\MainMenu\Provider\AbstractStaticMainMenuPluginProvider;
use ILIAS\MainMenu\Provider\StandardTopItemsProvider;
use srag\Plugins\SrCodeRedeem\Container;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class MainBarProvider extends AbstractStaticMainMenuPluginProvider
{
    public function getStaticTopItems(): array
    {
        return [];
    }

    public function getStaticSubItems(): array
    {
        $container = Container::getInstance();

        $top_items = new StandardTopItemsProvider($this->dic);
        $administration = $top_items->getAdministrationIdentification();

        return [
            $this->mainmenu->link($this->if->identifier('administrate_tokens'))
                           ->withTitle($container->translator()->txt('administrate_tokens'))
                           ->withAction($this->getTarget($container))
                           ->withParent($administration)
                           ->withVisibilityCallable(fn(): bool => $container->accessHandler()->isAdministrator())
        ];
    }

    /**
     * @description creates a URL to the plugin-administration
     */
    private function getTarget(Container $container): string
    {
        // http://bin-educa.ilias.localhost/ilias.php?baseClass=iladministrationgui&cmdNode=2f:lo:zx:zy:103&cmdClass=ilSrCrTokenAdministrationGUI&cmd=index&ref_id=31&ctype=Services&cname=Cron&slot_id=crnhk&plugin_id=srcoderedeem&pname=SrCodeRedeem

        $ctrl = $container->dic()->ctrl();
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'ref_id', 31);

        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'admin_mode', 'settings');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'ctype', 'Services');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'cname', 'Cron');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'slot_id', 'crnhk');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'pname', 'SrCodeRedeem');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'plugin_id', 'srcoderedeem');

        return $ctrl->getLinkTargetByClass(
            [
                \ilAdministrationGUI::class,
                \ilObjComponentSettingsGUI::class,
                \ilSrCodeRedeemConfigGUI::class,
                \ilSrCodeRedeemDispatcherGUI::class,
                \ilSrCrTokenAdministrationGUI::class
            ],
            'index'
        );
    }
}
