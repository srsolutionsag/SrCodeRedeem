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
class ResultCollection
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
        return array_filter($this->results, static function (Result $result) {
            return $result->hasSucceeded();
        });
    }

    public function getFailed(): array
    {
        return array_filter($this->results, static function (Result $result) {
            return !$result->hasSucceeded();
        });
    }

    // to string
    public function __toString(): string
    {
        return implode(
            "\n",
            array_map(static function (Result $result) {
                return $result->getSummary();
            }, $this->results)
        );
    }
}
