<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\Revoke\RevokePerformer;
use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Container;
use ILIAS\Cron\Schedule\CronJobScheduleType;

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
    private ActionRepository $action_repository;
    private RevokePerformer $revoke_perfomer;
    private TokenRepository $token_repository;
    private RevokeSchemeRepository $revoke_scheme_repository;

    public function __construct(ilSrCodeRedeemPlugin $plugin)
    {
        $container = Container::getInstance($plugin);
        $this->action_repository = $container->repositories()->actions();
        $this->token_repository = $container->repositories()->tokens();
        $this->revoke_scheme_repository = $container->repositories()->revokeSchemes();
        $this->revoke_perfomer = $container->revokePerformer();
    }

    public function getTitle(): string
    {
        return "Revoke Tokens";
    }

    public function getDescription(): string
    {
        return "This job will run all workflows that are configured to run via cron.";
    }

    public function getId(): string
    {
        return self::SRMS_WORKFLOW_JOB;
    }

    public function hasAutoActivation(): bool
    {
        return true;
    }

    public function hasFlexibleSchedule(): bool
    {
        return true;
    }

    public function getDefaultScheduleType(): CronJobScheduleType
    {
        return CronJobScheduleType::SCHEDULE_TYPE_IN_HOURS;
    }

    public function getDefaultScheduleValue(): ?int
    {
        return 6;
    }

    public function run(): ilCronJobResult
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
