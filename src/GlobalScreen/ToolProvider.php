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

use ILIAS\GlobalScreen\Scope\Tool\Provider\AbstractDynamicToolPluginProvider;
use ILIAS\GlobalScreen\ScreenContext\Stack\CalledContexts;
use ILIAS\UI\Component\Legacy\Legacy;
use ILIAS\GlobalScreen\ScreenContext\Stack\ContextCollection;
use ILIAS\UI\Component\Input\Container\Form\Standard;
use ILIAS\UI\Component\MessageBox\MessageBox;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;
use ILIAS\GlobalScreen\Identification\PluginIdentificationProvider;
use ILIAS\GlobalScreen\Identification\IdentificationProviderInterface;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ToolProvider extends AbstractDynamicToolPluginProvider
{
    protected IdentificationProviderInterface $if;
    public function getToolsForContextStack(CalledContexts $called_contexts): array
    {
        $container = Container::getInstance();
        return [
            $this->factory->tool($this->if->identifier('redeem'))
                          ->withTitle('Redeem')
                          ->withContentWrapper(fn (): Legacy => $this->dic->ui()->factory()->legacy(
                              $this->dic->ui()->renderer()->render(
                                  [
                                      // $this->getMessage($container),
                                      $this->buildRedeemForm($container)
                                  ]
                              )
                          ))
        ];
    }

    private function getMessage(Container $container): MessageBox
    {
        return $this->dic->ui()->factory()->messageBox()->info(
            $container->translator()->txt('redeem_info')
        );
    }

    private function buildRedeemForm(Container $container): Standard
    {
        $redeem_form = new RedeemForm(
            $this->dic->ctrl()->getFormActionByClass(
                [\ilUIPluginRouterGUI::class, \ilSrCrRedeemGUI::class]
            )
        );

        return $redeem_form->asForm();
    }

    public function isInterestedInContexts(): ContextCollection
    {
        return $this->context_collection->desktop();
    }
}
