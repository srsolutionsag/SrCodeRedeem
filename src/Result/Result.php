<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Result;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class Result
{
    public const SUCCESS = 1;
    public const FAILURE = 2;
    private string $summary;

    private int $status;
    private ?\DateTimeImmutable $date = null;
    private string $date_prefix = '';
    private string $date_suffix = '';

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
