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
class TokenAssignment
{
    public function __construct(private int $token_id, private int $user_id, private \DateTimeImmutable $redeemed_at)
    {
    }

    public function getTokenId(): int
    {
        return $this->token_id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getRedeemedAt(): \DateTimeImmutable
    {
        return $this->redeemed_at;
    }

    public function isRedeemed(): bool
    {
        return $this->redeemed_at !== null;
    }
}
