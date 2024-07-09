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
final class SchemeExpiryDateComputer
{
    public function computeExpiryDate(
        RevokeScheme $scheme,
        ?\DateTimeImmutable $from_date = null
    ): \DateTimeImmutable {
        $from_date ??= new \DateTimeImmutable();
        return $scheme->computeExpiryDate($from_date);
    }

    public function hasExpired(
        RevokeScheme $scheme,
        ?\DateTimeImmutable $from_date = null
    ): bool {
        $from_date ??= new \DateTimeImmutable();
        $expiry_date = $this->computeExpiryDate($scheme, $from_date);
        return $expiry_date < new \DateTimeImmutable();
    }
}
