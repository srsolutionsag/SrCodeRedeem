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

use ILIAS\GlobalScreen\Scope\Tool\Provider\AbstractDynamicToolPluginProvider;
use ILIAS\GlobalScreen\ScreenContext\Stack\CalledContexts;
use ILIAS\UI\Component\Legacy\Legacy;
use ILIAS\GlobalScreen\ScreenContext\Stack\ContextCollection;
use ILIAS\UI\Component\Input\Container\Form\Standard;
use ILIAS\UI\Component\MessageBox\MessageBox;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ToolProvider extends AbstractDynamicToolPluginProvider
{
    public function getToolsForContextStack(CalledContexts $called_contexts): array
    {
        $container = Container::getInstance();
        return [
            $this->factory->tool($this->if->identifier('redeem'))
                          ->withTitle('Redeem')
                          ->withContentWrapper(function () use ($container): Legacy {
                              return $this->dic->ui()->factory()->legacy(
                                  $this->dic->ui()->renderer()->render(
                                      [
                                          // $this->getMessage($container),
                                          $this->buildRedeemForm($container)
                                      ]
                                  )
                              );
                          })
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
