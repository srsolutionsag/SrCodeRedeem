<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme;

use srag\Plugins\SrCodeRedeem\Helper\FormElement;
use srag\Plugins\SrCodeRedeem\Helper\DataHolder;
use srag\Plugins\SrCodeRedeem\Helper\IdHolder;
use srag\Plugins\SrCodeRedeem\Translator;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
interface RevokeScheme extends FormElement, DataHolder, IdHolder
{
    public function __construct();

    public function withId(int $id): RevokeScheme;

    public function getType(): int;

    public function getOptions(): SchemeOptions;

    public function computeExpiryDate(\DateTimeImmutable $from_date): \DateTimeImmutable;

    public function getExpiryDeclaration(Translator $translator): string;
}
