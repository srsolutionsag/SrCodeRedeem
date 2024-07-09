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
use srag\Plugins\SrCodeRedeem\Translator;
use srag\Plugins\SrCodeRedeem\Result\Result;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 *
 *         This will be e ENUM later
 */
interface ActionHandler
{
    public function __construct(Container $container);

    public function perform(Action $action, int $for_user_id, Translator $translator): Result;

    public function revert(Action $action, int $for_user_id, Translator $translator, bool $dry_run): Result;
}
