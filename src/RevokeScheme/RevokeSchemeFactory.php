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

use srag\Plugins\SrCodeRedeem\RevokeScheme\Infinite\Infinite;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate\RelativeDate;
use srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate\AbsoluteDate;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class RevokeSchemeFactory
{
    public function createBySchemeType(int $scheme_type, array $options) : RevokeScheme
    {
        switch ($scheme_type) {
            case SchemeType::UNLIMITED:
                $scheme = new Infinite();
                $scheme->importData($options);
                return $scheme;
            case SchemeType::RELATIVE_DATE:
                $scheme = new RelativeDate();
                $scheme->importData($options);
                return $scheme;
            case SchemeType::ABSOLUTE_DATE:
                $scheme = new AbsoluteDate();
                $scheme->importData($options);
                return $scheme;
            default:
                throw new \InvalidArgumentException("Unknown scheme type: $scheme_type");
        }
    }
}
