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

namespace srag\Plugins\SrCodeRedeem\Presentation;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class PresentationDTO extends \ArrayObject
{
    public function __construct($array)
    {
        parent::__construct($array);
    }

    private function dateOrNull(string $key) : ?\DateTimeImmutable
    {
        return $this->offsetGet($key) !== null ? new \DateTimeImmutable($this->offsetGet($key)) : null;
    }

    public function getCreatedOn() : ?\DateTimeImmutable
    {
        return $this->dateOrNull('created_at');
    }

    public function getRedeemedOn() : ?\DateTimeImmutable
    {
        return $this->dateOrNull('redeemed_at');
    }

    public function getToken() : string
    {
        return $this->offsetGet('token') ?? '';
    }

    public function getTokenId() : int
    {
        return (int) $this->offsetGet('token_id');
    }
}
