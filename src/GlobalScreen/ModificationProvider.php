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

use ILIAS\UI\Component\Component;
use ILIAS\GlobalScreen\ScreenContext\Stack\CalledContexts;
use ILIAS\GlobalScreen\ScreenContext\Stack\ContextCollection;
use ILIAS\GlobalScreen\Scope\Layout\Provider\AbstractModificationPluginProvider;
use ILIAS\GlobalScreen\Scope\Layout\Factory\ContentModification;
use ILIAS\UICore\PageContentProvider;
use srag\Plugins\SrCodeRedeem\Container;
use ILIAS\GlobalScreen\Identification\IdentificationProviderInterface;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class ModificationProvider extends AbstractModificationPluginProvider
{
    private const CSS = './Customizing/global/plugins/Services/Cron/CronHook/SrCodeRedeem/templates/css/tool_message.css';
    private const IL_RIGHT_COL = 'il_right_col';
    private const CONTAINER = self::IL_RIGHT_COL;

    protected IdentificationProviderInterface $if;

    public function isInterestedInContexts(): ContextCollection
    {
        return $this->context_collection->desktop();
    }

    public function getContentModification(CalledContexts $screen_context_stack): ?ContentModification
    {
        $container = Container::getInstance();
        $config = $container->config();
        if (!$config->isDesktopActive()) {
            return null;
        }

        $token_repo = Container::getInstance()->repositories()->tokens();
        $this->dic->ui()->mainTemplate()->addCss(self::CSS);

        $has_redeemed = $token_repo->hasUserRedeemedCodes($this->dic->user()->getId());
        $redeem_form = $this->getRedeemForm();

        $this->dic->ui()->mainTemplate()->addCss(
            './Customizing/global/plugins/Services/Cron/CronHook/SrCodeRedeem/templates/css/desktop.css'
        );

        $this->addPanelToDashboard(
            $container->translator()->txt('redeem_code'),
            $redeem_form,
            $container->translator()->txt($has_redeemed ? 'tool_message_always' : 'tool_message')
        );

        return null;
    }

    protected function getRedeemForm(): Component
    {
        $redeem_form = new RedeemForm(
            $this->dic->ctrl()->getFormActionByClass(
                [\ilUIPluginRouterGUI::class, \ilSrCrRedeemGUI::class]
            )
        );
        return $redeem_form->asForm();
    }

    private function addPanelToDashboard(
        string $title,
        string|Component $content,
        string $message = ''
    ): void {
        // Read the current content from the PageContentProvider
        $page = new PageContentProvider($this->dic);
        $reflection = new \ReflectionClass($page);
        $property = $reflection->getProperty('content');
        $property->setAccessible(true);
        $current_content = $property->getValue($page);

        // Parse the HTML content to find the main content area
        libxml_use_internal_errors(true);
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $current_content);
        // read the DOM and prepend the tool message
        new \DomXPath($dom);
        $target_node = $dom->getElementById(self::CONTAINER);
        if ($target_node === null) {
            // If the node is not found, we cannot prepend the panel
            return;
        }

        $panel = $this->dic->ui()->factory()->panel()->standard(
            $title,
            [
                $this->dic->ui()->factory()->legacy($message),
                $content
            ]
        );

        $tool = new \DOMDocument();
        $tool->loadHTML('<?xml encoding="utf-8" ?>' . $this->dic->ui()->renderer()->render($panel));
        $new_node = $dom->importNode($tool->getElementsByTagName('div')->item(0), true);

        // add the new node before the first child of the target node
        if ($target_node->firstChild === null) {
            $target_node->appendChild($new_node);
        } else {
            $target_node->insertBefore($new_node, $target_node->firstChild);
        }
        $page::setContent($dom->saveHTML());
    }
}
