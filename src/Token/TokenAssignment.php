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

namespace srag\Plugins\SrCodeRedeem\Token;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenAssignment
{

    /**
     * @var int
     */
    private $token_id;
    /**
     * @var int
     */
    private $user_id;
    /**
     * @var \DateTimeImmutable
     */
    private $redeemed_at;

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
