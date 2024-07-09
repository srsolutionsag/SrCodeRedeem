<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Batch;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Batch
{
    public const CONTEXT_ADMINISTRATION = 1;
    public const CONTEXT_CORE_IMPORT = 2;
    protected ?int $id;
    protected string $title;
    protected int $context;

    public function __construct(?int $id, string $title, int $context)
    {
        $this->id = $id;
        $this->title = $title;
        $this->context = $context;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getContext(): int
    {
        return $this->context;
    }

    public function withId(int $id): Batch
    {
        $clone = clone $this;
        $clone->id = $id;
        return $clone;
    }
}
