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
                           ->withVisibilityCallable(function () use ($container) {
                               return $container->accessHandler()->isAdministrator();
                           })
        ];
    }

    /**
     * @description creates a URL to the plugin-administration
     */
    private function getTarget(Container $container): string
    {
        $ctrl = $container->dic()->ctrl();
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'ref_id', 31);

        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'admin_mode', 'settings');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'ctype', 'Services');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'cname', 'Cron');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'slot_id', 'crnhk');
        $ctrl->setParameterByClass(\ilObjComponentSettingsGUI::class, 'pname', 'SrCodeRedeem');

        return $ctrl->getLinkTargetByClass(
            [
                \ilAdministrationGUI::class,
                \ilObjComponentSettingsGUI::class,
                \ilSrCodeRedeemConfigGUI::class,
                \ilSrCodeRedeemDispatcherGUI::class,
                \ilSrCrTokenAdministrationGUI::class
            ]
        );
    }
}
