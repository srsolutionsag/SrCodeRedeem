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

    public function perform(Action $action, int $for_user_id, Translator $translator) : Result;

    public function revert(Action $action, int $for_user_id, Translator $translator, bool $dry_run) : Result;
}
