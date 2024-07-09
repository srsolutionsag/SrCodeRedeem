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

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
interface ActionOptions extends FormElement
{
    public function importDataAsArray(array $data): void;

    public function exportDataAsArray(): array;

    public function getAsPresentationString(): string;
}
