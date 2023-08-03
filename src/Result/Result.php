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

namespace srag\Plugins\SrCodeRedeem\Result;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class Result
{
    public const SUCCESS = 1;
    public const FAILURE = 2;
    /**
     * @var string
     */
    private $summary;

    private $status;
    /**
     * @var \DateTimeImmutable|null
     */
    private $date = null;
    /**
     * @var string
     */
    private $date_prefix = '';
    /**
     * @var string
     */
    private $date_suffix = '';

    private function __construct(int $status, string $summary)
    {
        $this->status = $status;
        $this->summary = $summary;
    }

    public static function success(string $summary): self
    {
        return new self(self::SUCCESS, $summary);
    }

    public static function failure(string $summary): self
    {
        return new self(self::FAILURE, $summary);
    }

    public function hasSucceeded(): bool
    {
        return $this->status === self::SUCCESS;
    }

    public function getSummary(): string
    {
        if ($this->date !== null) {
            return $this->summary . $this->date_prefix . $this->date->format('d.m.Y H:i:s') . $this->date_suffix;
        }

        return $this->summary;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function withDate(
        \DateTimeImmutable $date,
        string $prefix = '',
        string $suffix = ''
    ): self {
        $this->date_prefix = $prefix;
        $this->date_suffix = $suffix;
        $this->date = $date;
        return $this;
    }
}
