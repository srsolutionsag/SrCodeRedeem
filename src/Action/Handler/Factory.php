<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action\Handler;

use srag\Plugins\SrCodeRedeem\Action\Action;
use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesAction;
use srag\Plugins\SrCodeRedeem\Action\AssignRoles\AssignRolesHandler;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 *
 *         This will be e ENUM later
 */
class Factory
{
    private Container $container;

    public function __construct()
    {
        $this->container = Container::getInstance();
    }

    public function getHandlerForAction(Action $action): ActionHandler
    {
        switch (true) {
            case ($action instanceof AssignRolesAction):
                return new AssignRolesHandler($this->container);
            default:
                throw new \InvalidArgumentException("No handler found for action " . get_class($action));
        }
    }
}
