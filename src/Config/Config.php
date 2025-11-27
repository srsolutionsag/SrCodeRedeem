<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Config;

class Config
{
    public function isDesktopActive(): bool
    {
        return true;
    }

    public function isMetabarActive(): bool
    {
        return true;
    }

    public function isToolActive(): bool
    {
        return false;
    }
}
