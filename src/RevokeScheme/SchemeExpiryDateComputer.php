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
final class SchemeExpiryDateComputer
{
    public function computeExpiryDate(
        RevokeScheme $scheme,
        $from_date = null
    ): \DateTimeImmutable {
        $from_date = $from_date ?? new \DateTimeImmutable();
        return $scheme->computeExpiryDate($from_date);
    }

    public function hasExpired(
        RevokeScheme $scheme,
        $from_date = null
    ): bool {
        $from_date = $from_date ?? new \DateTimeImmutable();
        $expiry_date = $this->computeExpiryDate($scheme, $from_date);
        return $expiry_date < new \DateTimeImmutable();
    }
}
