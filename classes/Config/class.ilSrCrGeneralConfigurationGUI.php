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

use srag\Plugins\SrCodeRedeem\Config\General\GeneralConfigForm;
use srag\Plugins\SrCodeRedeem\Import\ILIASCodes;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeType;
use srag\Plugins\SrCodeRedeem\RevokeScheme\Unit;

class ilSrCrGeneralConfigurationGUI extends ilSrCrAbstractGUI
{
    public const CMD_SAVE = 'save';
    public const PARAM_WORKFLOW = 'workflow';
    public const CMD_TRIAGE_WORKFLOW = 'triageWorkflow';
    const CMD_MIGRATE = 'migrate';

    /**
     * @var GeneralConfigForm
     */
    private $form;
    /**
     * @var ILIASCodes
     */
    private $ilias_codes_migration;

    public function __construct()
    {
        parent::__construct();
        $this->ilias_codes_migration = new ILIASCodes();
    }

    protected function index() : void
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

    protected function migrate() : void
    {
        // currently we do not have a form to create a default revoke scheme, therefore we pass one here
        $revoke_scheme = $this->container->revokeSchemeFactory()->createBySchemeType(
            SchemeType::RELATIVE_DATE,
            ["amount" => 84, "unit" => Unit::MONTHS]
        );

        $this->ilias_codes_migration->migrate($revoke_scheme);
        ilUtil::sendSuccess($this->translator->txt("ilias_codes_migration_success"), true);
        $this->ctrl->redirect($this, self::CMD_INDEX);
    }

    protected function setupGlobalTemplate(
        ilGlobalTemplateInterface $template,
        ilSrCrTabManager $tabs
    ) : void {
        $template->setTitle($this->translator->txt("general_configuration"));

        $tabs->addConfigurationTab(true);
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command) : bool
    {
        return $access_handler->isAdministrator();
    }
}
