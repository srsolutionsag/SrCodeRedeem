<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use ILIAS\UI\Component\Input\Container\Form\Standard;

use srag\Plugins\SrCodeRedeem\Redeem\RedeemForm;
use srag\Plugins\SrCodeRedeem\Redeem\RedeemPerformer;
use srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer;

/**
 * @ilCtrl_IsCalledBy ilSrCrRevokeGUI: ilSrCodeRedeemDispatcherGUI
 */
class ilSrCrRevokeGUI extends ilSrCrAbstractGUI
{
    protected const CMD_PERFORM_DRY_RUN = 'performDryRun';
    private RevokePerformer $revoke_performer;
    private RevokeSchemeRepository $revoke_scheme_repository;
    private TokenRepository $token_repository;
    private ActionRepository $action_repository;

    public function __construct()
    {
        parent::__construct();
        $this->revoke_scheme_repository = $this->container->repositories()->revokeSchemes();
        $this->token_repository = $this->container->repositories()->tokens();
        $this->action_repository = $this->container->repositories()->actions();
        $this->revoke_performer = $this->container->revokePerformer();
    }

    protected function setupGlobalTemplate(ilGlobalTemplateInterface $template, ilSrCrTabManager $tabs): void
    {
        $template->setTitle($this->translator->txt(ilSrCrTabManager::TAB_REVOKE_PERFORMER));
        $tabs->addConfigurationTab(true, ilSrCrTabManager::TAB_REVOKE_PERFORMER);
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command): bool
    {
        return $access_handler->isAdministrator();
    }

    protected function index(): void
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

    protected function performDryRun(): void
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
     * @return Standard
     */
    protected function buildDateForm(): Standard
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
