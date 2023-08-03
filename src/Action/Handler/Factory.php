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
 */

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

    /**
     * @var Container
     */
    private $container;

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
