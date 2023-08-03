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

namespace srag\Plugins\SrCodeRedeem\Batch;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Batch
{
    public const CONTEXT_ADMINISTRATION = 1;
    public const CONTEXT_CORE_IMPORT = 2;
    /**
     * @var int|null
     */
    protected $id;
    /**
     * @var string
     */
    protected $title = '';
    /**
     * @var int
     */
    protected $context = self::CONTEXT_ADMINISTRATION;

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
