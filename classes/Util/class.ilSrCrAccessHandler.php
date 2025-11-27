<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

use ILIAS\DI\RBACServices;
use srag\Plugins\SrLifeCycleManager\Config\IConfig;

class ilSrCrAccessHandler
{
    /**
     * @var IConfig
     */
    protected $config;

    /**
     * @param IConfig $config
     */
    public function __construct(protected RBACServices $access, protected \ilObjUser $user)
    {
    }

    /**
     * Checks if the current user is assigned the global administrator role.
     */
    public function isAdministrator(): bool
    {
        return $this->access->review()->isAssigned(
            $this->user->getId(),
            (int) SYSTEM_ROLE_ID
        );
    }

    /**
     * Checks if the current user is administrator of the given object (ref-id).
     */
    public function isAdministratorOf(int $ref_id): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        try {
            $participants = ilParticipants::getInstance($ref_id);
        } catch (InvalidArgumentException) {
            return false;
        }

        return in_array(
            $this->user->getId(),
            $participants->getAdmins(),
            true
        );
    }

    /**
     * Checks if the current user is not logged in (anonymous).
     */
    public function isAnonymous(): bool
    {
        return ((int) ANONYMOUS_USER_ID === $this->user->getId());
    }

    /**
     * Checks if the given user id matches the current user id.
     */
    public function isCurrentUser(int $user_id): bool
    {
        return ($user_id === $this->user->getId());
    }
}
