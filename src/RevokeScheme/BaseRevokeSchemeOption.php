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

use srag\Plugins\SrCodeRedeem\Helper\DataHolderHelper;
use srag\Plugins\SrCodeRedeem\Helper\DataHolder;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BaseRevokeSchemeOption implements DataHolder, SchemeOptions
{
    use DataHolderHelper;
}
