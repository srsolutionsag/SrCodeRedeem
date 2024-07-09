<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme;

use srag\Plugins\SrCodeRedeem\Helper\DataHolderHelper;
use srag\Plugins\SrCodeRedeem\Helper\DataHolder;
use srag\Plugins\SrCodeRedeem\Helper\IdHolderHelper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BaseRevokeScheme implements DataHolder, RevokeScheme
{
    use DataHolderHelper;
    use IdHolderHelper;

    public function withId(int $id): RevokeScheme
    {
        $clone = clone $this;
        $clone->id = $id;
        return $clone;
    }

    public function importData(array $data): void
    {
        $this->updateOptionByArray($data);
    }

    public function exportData(): array
    {
        return $this->getOptions()->exportData();
    }

    abstract protected function updateOptionByArray(array $data): void;
}
