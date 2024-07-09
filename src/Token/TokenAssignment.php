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
    private int $token_id;
    private int $user_id;
    private \DateTimeImmutable $redeemed_at;

    public function __construct(int $token_id, int $user_id, \DateTimeImmutable $redeemed_at)
    {
        $this->token_id = $token_id;
        $this->user_id = $user_id;
        $this->redeemed_at = $redeemed_at;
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
