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

use srag\Plugins\SrCodeRedeem\Helper\IdHolderHelper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Token
{
    use IdHolderHelper;

    /**
     * @var string|null
     */
    private $token;
    /**
     * @var \DateTimeImmutable|null
     */
    private $created;
    /**
     * @var int|null
     */
    private $created_by;
    /**
     * @var \DateTimeImmutable|null
     */
    private $modified;
    /**
     * @var int|null
     */
    private $modified_by;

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
