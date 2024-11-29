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
class ResultCollection implements \Stringable
{
    /**
     * @var Result[]
     */
    protected $results = [];

    public function add(Result $result): void
    {
        $this->results[] = $result;
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function getSucceeded(): array
    {
        return array_filter($this->results, static fn(Result $result): bool => $result->hasSucceeded());
    }

    public function getFailed(): array
    {
        return array_filter($this->results, static fn(Result $result): bool => !$result->hasSucceeded());
    }

    // to string
    public function __toString(): string
    {
        return implode(
            "\n",
            array_map(static fn(Result $result): string => $result->getSummary(), $this->results)
        );
    }
}
