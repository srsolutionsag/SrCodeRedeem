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

use srag\Plugins\SrCodeRedeem\Container;

/**
 * This is the entry point of the plugin-configuration.
 *
 * @author       Thibeau Fuhrer <thibeau@sr.solutions>
 *
 * The classes only purpose is, to forward requests to the configuration
 * to the actual implementation: @see ilSrConfigGUI.
 *
 * @noinspection AutoloadingIssuesInspection
 */
class ilSrCodeRedeemWorkflowJob extends ilCronJob
{
    public const SRMS_WORKFLOW_JOB = "srcr_check";
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionRepository
     */
    private $action_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer
     */
    private $revoke_perfomer;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    private $token_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository
     */
    private $revoke_scheme_repository;

    public function __construct(ilSrCodeRedeemPlugin $plugin)
    {
        $container = Container::getInstance($plugin);
        $this->action_repository = $container->repositories()->actions();
        $this->token_repository = $container->repositories()->tokens();
        $this->revoke_scheme_repository = $container->repositories()->revokeSchemes();
        $this->revoke_perfomer = $container->revokePerformer();
    }

    public function getTitle() : string
    {
        return "Revoke Tokens";
    }

    public function getDescription() : string
    {
        return "This job will run all workflows that are configured to run via cron.";
    }

    public function getId() : string
    {
        return self::SRMS_WORKFLOW_JOB;
    }

    public function hasAutoActivation() : bool
    {
        return true;
    }

    public function hasFlexibleSchedule() : bool
    {
        return true;
    }

    public function getDefaultScheduleType() : int
    {
        return ilCronJob::SCHEDULE_TYPE_IN_HOURS;
    }

    public function getDefaultScheduleValue() : ?int
    {
        return 6;
    }

    public function run() : ilCronJobResult
    {
        $this->revoke_perfomer->setDryRun(false); // run for real

        $result = new ilCronJobResult();
        $message = '';
        foreach (
            $this->action_repository->getActionsToRevertNow(
                $this->token_repository,
                $this->revoke_scheme_repository
            ) as $dto
        ) {
            $result_collection = $this->revoke_perfomer->revoke($dto->getToken());
            $message .= $result_collection->__toString() . "\n";
        }
        $result->setStatus(ilCronJobResult::STATUS_OK);
        $result->setMessage($message);

        return $result;
    }
}
