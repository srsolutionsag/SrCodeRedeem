<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Helper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
trait DataHolderHelper
{
    private function serializer(): Serializer
    {
        return new Serializer();
    }

    abstract public function importData(array $data): void;

    abstract public function exportData(): array;

    public function importFromString(string $data): void
    {
        $this->importData($this->serializer()->unserialize($data));
    }

    public function exportToString(): string
    {
        return $this->serializer()->serialize($this->exportData());
    }
}
