<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action;

use srag\Plugins\SrCodeRedeem\Helper\FormElement;
use srag\Plugins\SrCodeRedeem\Helper\DataHolder;
use srag\Plugins\SrCodeRedeem\Helper\IdHolder;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
interface Action extends FormElement, DataHolder, IdHolder
{
    public function withId(int $id): Action;

    public function getType(): int;

    public function getOptions(): ActionOptions;

    public function canBeSuperSeded(): bool;

    public function calculateOptionsForRevert(ActionOptions $option_of_superseding_action): ActionOptions;
}
