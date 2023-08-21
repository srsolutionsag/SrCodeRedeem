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

use srag\Plugins\SrCodeRedeem\Translator;
use srag\Plugins\SrCodeRedeem\Container;

/**
 * This class is responsible for managing the plugin tabs.
 *
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 *
 * This helper class is meant to centralize the tabs implementation
 * and simplify their management. All methods in this class (except
 * any additional getters) should be fluent (return this instance).
 *
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrCrTabManager
{
    // ilSrTabManager tab name and ids:
    public const TAB_CONFIG = 'tab_config_index';
    // ilSrTabManager language variables:
    protected const MSG_BACK_TO = 'msg_back_to';
    public const TAB_ADMINISTRATE_TOKENS = 'administrate_tokens';
    public const TAB_REVOKE_PERFORMER = 'revoke_performer';
    /**
     * @var Container
     */
    protected $container;
    /**
     * @var Translator
     */
    protected $translator;

    /**
     * @var ilSrCrAccessHandler
     */
    protected $access_handler;

    /**
     * @var ilTabsGUI
     */
    protected $tabs;

    /**
     * @var ilCtrl
     */
    protected $ctrl;

    /**
     * @var int
     */
    protected $origin;

    public function __construct(
        Container $container
    ) {
        $this->access_handler = $container->accessHandler();
        $this->translator = $container->translator();
        $this->tabs = $container->dic()->tabs();
        $this->ctrl = $container->dic()->ctrl();
        $this->origin = $container->origin();
        $this->container = $container;
    }

    public function addConfigurationTab(bool $is_active = false, string $activated_feature = null) : self
    {
        // add plugin-configuration tab only for administrator
        if (!$this->access_handler->isAdministrator()) {
            return $this;
        }

        $this->tabs->addTab(
            self::TAB_CONFIG,
            $this->translator->txt(self::TAB_CONFIG),
            $this->ctrl->getLinkTargetByClass(
                ilSrCrTokenAdministrationGUI::class,
                ilSrCrTokenAdministrationGUI::CMD_INDEX
            )
        );
        if ($is_active) {
            $this->addFeaturesSubTabs($activated_feature);

            $this->tabs->addSubTab(
                self::TAB_CONFIG,
                $this->translator->txt(self::TAB_CONFIG),
                $this->ctrl->getLinkTargetByClass(
                    ilSrCrGeneralConfigurationGUI::class,
                    ilSrCrGeneralConfigurationGUI::CMD_INDEX
                )
            );
            if ($activated_feature === null) {
                $this->tabs->activateSubTab(self::TAB_CONFIG);
            }
        }

        if ($is_active) {
            $this->setActiveTab(self::TAB_CONFIG);
        }

        return $this;
    }

    public function addFeaturesSubTabs(string $active_feature = null) : self
    {
        if (!$this->access_handler->isAdministrator()) {
            return $this;
        }

        // Token management
        $this->tabs->addSubTab(
            self::TAB_ADMINISTRATE_TOKENS,
            $this->translator->txt(self::TAB_ADMINISTRATE_TOKENS),
            $this->ctrl->getLinkTargetByClass(
                ilSrCrTokenAdministrationGUI::class
            )
        );

        // Revoke Tab
        $this->tabs->addSubTab(
            self::TAB_REVOKE_PERFORMER,
            $this->translator->txt(self::TAB_REVOKE_PERFORMER),
            $this->ctrl->getLinkTargetByClass(
                ilSrCrRevokeGUI::class
            )
        );

        if ($active_feature !== null) {
            $this->tabs->activateSubTab($active_feature);
        }
        return $this;
    }

    public function setBackTab(string $url) : self
    {
        $this->tabs->setBackTarget(
            $this->translator->txt(self::MSG_BACK_TO),
            $url
        );
        return $this;
    }

    /**
     * Shows a given tab-id as activated (can only be one at a time).
     *
     * @param string $tab_id
     * @return self
     */
    public function setActiveTab(string $tab_id) : self
    {
        $this->tabs->activateTab($tab_id);
        return $this;
    }

    /**
     * Deactivates all activated tabs by setting an invalid character as id.
     *
     * @return $this
     */
    public function deactivateTabs() : self
    {
        $this->setActiveTab('§');
        return $this;
    }

    /**
     * Returns whether the current user is in the administration context or not.
     *
     * @return bool
     */
    protected function inAdministration() : bool
    {
        return (ilSrCodeRedeemDispatcherGUI::ORIGIN_TYPE_ADMINISTRATION === $this->origin);
    }

    /**
     * Returns whether the current user is in the repository context or not.
     *
     * @return bool
     */
    protected function inRepository() : bool
    {
        return (ilSrCodeRedeemDispatcherGUI::ORIGIN_TYPE_REPOSITORY === $this->origin);
    }
}
