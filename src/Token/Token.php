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

use srag\Plugins\SrCodeRedeem\Helper\IdHolderHelper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Token
{
    use IdHolderHelper;

    private ?string $token;
    private ?\DateTimeImmutable $created;
    private ?int $created_by;
    private ?\DateTimeImmutable $modified;
    private ?int $modified_by;

    public function __construct(
        ?int $id = null,
        ?string $token = null,
        ?\DateTimeImmutable $created = null,
        ?int $created_by = null,
        ?\DateTimeImmutable $modified = null,
        ?int $modified_by = null
    ) {
        $this->id = $id;
        $this->token = $token;
        $this->created = $created;
        $this->created_by = $created_by;
        $this->modified = $modified;
        $this->modified_by = $modified_by;
    }

    public function withId(int $id): Token
    {
        $clone = clone $this;
        $clone->id = $id;
        return $clone;
    }

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function getCreated(): ?\DateTimeImmutable
    {
        return $this->created;
    }

    public function getCreatedBy(): ?int
    {
        return $this->created_by;
    }

    public function getModified(): ?\DateTimeImmutable
    {
        return $this->modified;
    }

    public function getModifiedBy(): ?int
    {
        return $this->modified_by;
    }
}
