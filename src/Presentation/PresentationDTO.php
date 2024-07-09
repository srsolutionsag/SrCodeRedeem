<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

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

    private function dateOrNull(string $key): ?\DateTimeImmutable
    {
        return $this->offsetGet($key) !== null ? new \DateTimeImmutable($this->offsetGet($key)) : null;
    }

    public function getCreatedOn(): ?\DateTimeImmutable
    {
        return $this->dateOrNull('created_at');
    }

    public function getRedeemedOn(): ?\DateTimeImmutable
    {
        return $this->dateOrNull('redeemed_at');
    }

    public function getToken(): string
    {
        return $this->offsetGet('token') ?? '';
    }

    public function getTokenId(): int
    {
        return (int) $this->offsetGet('token_id');
    }
}
