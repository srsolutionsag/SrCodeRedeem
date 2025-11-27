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

use ILIAS\GlobalScreen\Scope\MetaBar\Provider\AbstractStaticMetaBarPluginProvider;
use srag\Plugins\SrCodeRedeem\Container;
use ILIAS\UI\Component\Input\Container\Form\Standard;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class MetaBarProvider extends AbstractStaticMetaBarPluginProvider
{
    public function getMetaBarItems(): array
    {
        $container = Container::getInstance();
        if (!$container->config()->isMetabarActive()) {
            return [];
        }

        return [
            $this->meta_bar->topLegacyItem($this->if->identifier('redeem_code'))
                           ->withVisibilityCallable(
                               fn(): bool => !$container->accessHandler()->isAnonymous()
                                   && $container->dic()->user()->getId() !== 0
                           )
                           ->withSymbol(
                               $this->dic->ui()->factory()->symbol()->glyph()->add()
                           )
                           ->withLegacyContent(
                               $this->dic->ui()->factory()->legacy(
                                   $this->dic->ui()->renderer()->render(
                                       $this->buildRedeemForm()
                                   )
                               )
                           )
                           ->withTitle($container->translator()->txt('redeem_code'))
                           ->withPosition(1)
        ];
    }

    private function buildRedeemForm(): Standard
    {
        $redeem_form = new RedeemForm(
            $this->dic->ctrl()->getFormActionByClass(
                [\ilUIPluginRouterGUI::class, \ilSrCrRedeemGUI::class]
            )
        );
        return $redeem_form->asForm();
    }
}
