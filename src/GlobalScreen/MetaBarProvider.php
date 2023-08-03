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

use ILIAS\GlobalScreen\Scope\MetaBar\Provider\AbstractStaticMetaBarPluginProvider;
use srag\Plugins\SrCodeRedeem\Container;
use ILIAS\UI\Component\Input\Container\Form\Standard;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class MetaBarProvider extends AbstractStaticMetaBarPluginProvider
{
    public function getMetaBarItems() : array
    {
        $container = Container::getInstance();
        return [
            $this->meta_bar->topLegacyItem($this->if->identifier('redeem_code'))
                           ->withVisibilityCallable(function () use ($container) : bool {
                               return !$container->accessHandler()->isAnonymous() && $container->dic()->user()->getId(
                                   ) !== 0;
                           })
                           ->withSymbol(
                               $this->dic->ui()->factory()->symbol()->glyph()->add()
                           )
                           ->withLegacyContent(
                               $this->dic->ui()->factory()->legacy(
                                   $this->dic->ui()->renderer()->render(
                                       $this->buildRedeemForm($container)
                                   )
                               )
                           )
                           ->withTitle($container->translator()->txt('redeem_code'))
                           ->withPosition(1)
        ];
    }

    private function buildRedeemForm(Container $container) : Standard
    {
        $redeem_form = new RedeemForm(
            $this->dic->ctrl()->getFormActionByClass(
                [\ilUIPluginRouterGUI::class, \ilSrCrRedeemGUI::class]
            )
        );

        return $redeem_form->asForm();
    }
}
