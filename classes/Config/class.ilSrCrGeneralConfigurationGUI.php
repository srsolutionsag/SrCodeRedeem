<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\Plugins\SrCodeRedeem\Import\ILIASCodes;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeType;
use srag\Plugins\SrCodeRedeem\RevokeScheme\Unit;

class ilSrCrGeneralConfigurationGUI extends ilSrCrAbstractGUI
{
    public const CMD_SAVE = 'save';
    public const PARAM_WORKFLOW = 'workflow';
    public const CMD_TRIAGE_WORKFLOW = 'triageWorkflow';
    public const CMD_MIGRATE = 'migrate';
    private ILIASCodes $ilias_codes_migration;
    private ilGlobalTemplateInterface $global_template;

    public function __construct()
    {
        global $DIC;
        parent::__construct();
        $this->ilias_codes_migration = new ILIASCodes();
        $this->global_template = $DIC->ui()->mainTemplate();
    }

    protected function index(): void
    {
        if ($this->ilias_codes_migration->has()) {
            $this->render(
                $this->ui_factory->messageBox()->info(
                    sprintf(
                        $this->translator->txt("ilias_codes_migration"),
                        $this->ilias_codes_migration->count()
                    )
                )->withButtons(
                    [
                        $this->ui_factory->button()->standard(
                            $this->translator->txt("ilias_codes_migration_start"),
                            $this->ctrl->getLinkTarget(
                                $this,
                                self::CMD_MIGRATE
                            )
                        )
                    ]
                )
            );
        } else {
            $this->render(
                $this->ui_factory->messageBox()->info($this->translator->txt("ilias_codes_migration_not_needed"))
            );
        }
    }

    protected function migrate(): void
    {
        // currently we do not have a form to create a default revoke scheme, therefore we pass one here
        $revoke_scheme = $this->container->revokeSchemeFactory()->createBySchemeType(
            SchemeType::RELATIVE_DATE,
            ["amount" => 84, "unit" => Unit::MONTHS]
        );

        $this->ilias_codes_migration->migrate($revoke_scheme);
        $this->global_template->setOnScreenMessage(
            ilGlobalTemplateInterface::MESSAGE_TYPE_SUCCESS,
            $this->translator->txt("ilias_codes_migration_success"),
            true
        );
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function setupGlobalTemplate(
        ilGlobalTemplateInterface $template,
        ilSrCrTabManager $tabs
    ): void {
        $template->setTitle($this->translator->txt("general_configuration"));

        $tabs->addConfigurationTab(true);
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command): bool
    {
        return $access_handler->isAdministrator();
    }
}
