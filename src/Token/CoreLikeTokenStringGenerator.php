<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Token;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class CoreLikeTokenStringGenerator implements TokenStringGenerator
{
    private const LENGTH = 10;

    public function generate(): string
    {
        // generate a random string with numbers, uppercase and lowercase letter which is 10 chars long
        return substr(
            str_shuffle(str_repeat('0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', 10)),
            0,
            self::LENGTH
        );
    }
}
