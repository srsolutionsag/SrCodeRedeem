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
