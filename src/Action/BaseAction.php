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
