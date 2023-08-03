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
