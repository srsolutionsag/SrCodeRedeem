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
    protected RBACServices $access;

    /**
     * @var IConfig
     */
    protected $config;

    protected \ilObjUser $user;

    /**
     * @param RBACServices $access
     * @param IConfig      $config
     * @param ilObjUser    $user
     */
    public function __construct(
        RBACServices $access,
        ilObjUser $user
    ) {
        $this->access = $access;
        $this->user = $user;
    }

    /**
     * Checks if the current user is assigned the global administrator role.
     *
     * @return bool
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
     *
     * @param int $ref_id
     * @return bool
     */
    public function isAdministratorOf(int $ref_id): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        try {
            $participants = ilParticipants::getInstance($ref_id);
        } catch (InvalidArgumentException $e) {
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
     *
     * @return bool
     */
    public function isAnonymous(): bool
    {
        return ((int) ANONYMOUS_USER_ID === (int) $this->user->getId());
    }

    /**
     * Checks if the given user id matches the current user id.
     *
     * @param int $user_id
     * @return bool
     */
    public function isCurrentUser(int $user_id): bool
    {
        return ($user_id === $this->user->getId());
    }
}
