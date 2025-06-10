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

use ILIAS\GlobalScreen\ScreenContext\Stack\CalledContexts;
use ILIAS\UI\Component\Legacy\Legacy;
use ILIAS\GlobalScreen\ScreenContext\Stack\ContextCollection;
use ILIAS\GlobalScreen\Scope\Layout\Provider\AbstractModificationPluginProvider;
use ILIAS\GlobalScreen\Scope\Layout\Factory\ContentModification;
use ILIAS\UICore\PageContentProvider;
use srag\Plugins\SrCodeRedeem\Container;
use ILIAS\GlobalScreen\Identification\IdentificationProviderInterface;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ModificationProvider extends AbstractModificationPluginProvider
{
    protected IdentificationProviderInterface $if;

    public function isInterestedInContexts(): ContextCollection
    {
        return $this->context_collection->desktop();
    }

    public function getContentModification(CalledContexts $screen_context_stack): ?ContentModification
    {
        $container = Container::getInstance();
        if (!$container->config()->isDesktopActive()) {
            return null;
        }

        $token_repo = Container::getInstance()->repositories()->tokens();
        if ($token_repo->hasUserRedeemedCodes($this->dic->user()->getId())) {
            return null;
        }

        $tool_message = $this->getToolMessage();
        $this->dic->ui()->mainTemplate()->addCss(
            './Customizing/global/plugins/Services/Cron/CronHook/SrCodeRedeem/templates/css/tool_message.css'
        );

        return $this->factory->content()->withHighPriority()->withModification(
            function (?Legacy $legacy) use ($screen_context_stack, $tool_message): ?Legacy {
                // This return the standard page content of the dashboard, we can use it to prepend something e.g.
                $legacy = $this->dic->ui()->factory()->legacy(
                    $tool_message .
                    $this->dic->ui()->renderer()->render($legacy)
                );

                $page = new PageContentProvider($this->dic);

                return $page->getContentModification($screen_context_stack)->getModification()($legacy);
            }
        );
    }

    protected function getToolMessage(): string
    {
        $container = Container::getInstance();
        $tpl = new \ilTemplate(
            "./Customizing/global/plugins/Services/Cron/CronHook/SrCodeRedeem/templates/tpl.tool_message.html",
            true,
            true
        );
        $tpl->setVariable("MESSAGE", $container->translator()->txt('tool_message'));
        return $tpl->get();
    }
}
