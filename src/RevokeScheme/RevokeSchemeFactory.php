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

use srag\Plugins\SrCodeRedeem\RevokeScheme\Infinite\Infinite;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate\RelativeDate;
use srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate\AbsoluteDate;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class RevokeSchemeFactory
{
    public function createBySchemeType(int $scheme_type, array $options): RevokeScheme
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
