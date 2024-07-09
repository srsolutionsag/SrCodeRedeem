<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Action;

use srag\Plugins\SrCodeRedeem\Helper\DataHolderHelper;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use srag\Plugins\SrCodeRedeem\Helper\IdHolderHelper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BaseAction implements Action
{
    use DataHolderHelper;
    use IdHolderHelper;
    use FormElementHelper;

    public function exportData(): array
    {
        return $this->getOptions()->exportDataAsArray();
    }

    public function importData(array $data): void
    {
        $this->getOptions()->importDataAsArray($data);
    }

    public function withId(int $id): Action
    {
        $clone = clone $this;
        $clone->id = $id;

        return $clone;
    }
}
