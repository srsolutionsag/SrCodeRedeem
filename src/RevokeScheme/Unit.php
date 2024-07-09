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

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Unit
{
    public const DAYS = 1;
    public const WEEKS = 2;

    public const MONTHS = 3;

    public const YEARS = 4;

    public static function mapUnitForDateTime(int $unit): string
    {
        switch ($unit) {
            case Unit::DAYS:
                return 'day';
            case Unit::WEEKS:
                return 'week';
            case Unit::MONTHS:
                return 'month';
            case Unit::YEARS:
                return 'year';
            default:
                throw new \InvalidArgumentException('Invalid unit');
        }
    }
}
