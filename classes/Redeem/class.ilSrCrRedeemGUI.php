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

/**
 * @ilCtrl_IsCalledBy ilSrCrRedeemGUI: ilUIPluginRouterGUI
 */
class ilSrCrRedeemGUI extends ilSrCrAbstractGUI
{
    /**
     * @var RedeemPerformer
     */
    private $redeem;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    private $token_repository;

    public function __construct()
    {
        parent::__construct();
        $this->redeem = $this->container->redeemPerformer();
        $this->token_repository = $this->container->repositories()->tokens();
    }

    protected function setupGlobalTemplate(ilGlobalTemplateInterface $template, ilSrCrTabManager $tabs) : void
    {
        $template->setTitle($this->translator->txt("redeem_code"));
        $tabs->setBackTab($this->getBackTarget());
    }

    protected function canUserExecute(ilSrCrAccessHandler $access_handler, string $command) : bool
    {
        return !$access_handler->isAnonymous();
    }

    protected function index() : void
    {
        $redeem_form = new RedeemForm(
            $this->container->dic()->ctrl()->getFormAction($this)
        );
        $form = $redeem_form->asForm()
                            ->withRequest(
                                $this->container->dic()->http()->request()
                            );
        $data = $form->getData();
        if ($data === null) {
            $this->render($form);
            return;
        }
        $token_string = $data[0] ?? '';
        $token = $this->token_repository->getByTokenString($token_string);
        if ($token === null) {
            $this->render($form);
            return;
        }
        // redeem code and redirect back to dashboard
        try {
            $result = $this->redeem->redeem(
                $token,
                $this->user->getId()
            );
        } catch (Throwable $t) {
            $this->container->dic()->ui()->mainTemplate()->setOnScreenMessage(
                'failure',
                $t->getMessage()
            );
            $this->render($form);
            return;
        }

        $this->container->dic()->ui()->mainTemplate()->setOnScreenMessage(
            'success',
            $result->__toString(),
            true
        );

        $this->container->dic()->ctrl()->redirectToURL(
            $this->getBackTarget()
        );
    }

    protected function getBackTarget() : string
    {
        $referrer = $this->container->dic()->http()->request()->getHeader(
            'referer'
        )[0];
        if (stripos($referrer, self::class) !== false) {
            $referrer = null;
        }

        return $referrer ?? $this->ctrl->getLinkTargetByClass(ilDashboardGUI::class);
    }
}
