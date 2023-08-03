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
