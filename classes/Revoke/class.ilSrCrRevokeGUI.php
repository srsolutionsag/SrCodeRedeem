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
 * @author Fabian Schmid <fabian@sr.solutions>
 */

declare(strict_types=1);

use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemPerformer;
use srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer;

/**
 * @ilCtrl_IsCalledBy ilSrCrRevokeGUI: ilSrCodeRedeemDispatcherGUI
 */
class ilSrCrRevokeGUI extends ilSrCrAbstractGUI
{
    protected const CMD_PERFORM_DRY_RUN = 'performDryRun';
    /**
     * @var RevokePerformer
     */
    private $revoke_performer;
    private $revoke_scheme_repository;
    private $token_repository;
    private $action_repository;

    public function __construct()
    {
        parent::__construct();
        $this->revoke_scheme_repository = $this->container->repositories()->revokeSchemes();
        $this->token_repository = $this->container->repositories()->tokens();
        $this->action_repository = $this->container->repositories()->actions();
        $this->revoke_performer = $this->container->revokePerformer();
    }

    protected function setupGlobalTemplate(ilGlobalTemplateInterface $template, ilSrCrTabManager $tabs) : void
    {
        $template->setTitle($this->translator->txt(ilSrCrTabManager::TAB_REVOKE_PERFORMER));
        $tabs->addConfigurationTab(true, ilSrCrTabManager::TAB_REVOKE_PERFORMER);
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command) : bool
    {
        return $access_handler->isAdministrator();
    }

    protected function index() : void
    {
        $this->renderMultiple(
            [
                $this->ui_factory->messageBox()->info(
                    $this->translator->txt("revoke_dry_run_info")
                ),
                $this->buildDateForm()
            ]
        );
    }

    protected function performDryRun() : void
    {
        $form = $this->buildDateForm()->withRequest($this->request);
        $data = $form->getData();
        if ($data === null) {
            $this->render($form);
            return;
        }

        $date = $data['date'] ?? new DateTimeImmutable();

        $this->revoke_performer->setDryRun(true);
        $items = [];
        foreach (
            $this->action_repository->getActionsToRevertNow(
                $this->token_repository,
                $this->revoke_scheme_repository,
                $date
            ) as $dto
        ) {
            $result_collection = $this->revoke_performer->revoke($dto->getToken());

            $items[$dto->getToken()->getToken()] = $result_collection->__toString();
        }
        $this->render(
            $this->ui_factory->panel()->standard(
                $this->translator->txt("revoke_dry_run_results"),
                $this->ui_factory->listing()->descriptive($items)
            )
        );
    }

    /**
     * @return \ILIAS\UI\Component\Input\Container\Form\Standard
     */
    protected function buildDateForm() : \ILIAS\UI\Component\Input\Container\Form\Standard
    {
        return $this->ui_factory->input()->container()->form()->standard(
            $this->ctrl->getFormAction($this, self::CMD_PERFORM_DRY_RUN),
            [
                'date' => $this->ui_factory->input()->field()
                                           ->dateTime(
                                               $this->translator->txt("revoke_dry_run_date")
                                           )
                                           ->withUseTime(true)
                                           ->withRequired(true)
                                           ->withValue(date(DATE_ATOM))
            ]
        );
    }
}
