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
 *
 *         This will be e ENUM later
 */
interface SchemeType
{
    public const UNLIMITED = 1;
    public const RELATIVE_DATE = 2;
    public const ABSOLUTE_DATE = 4;
}
