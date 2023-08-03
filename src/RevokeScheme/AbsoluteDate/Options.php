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

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeSchemeOption;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Options extends BaseRevokeSchemeOption implements SchemeOptions
{
    use FormElementHelper;

    private const ABSOLUTE_DATE = 'absolute_date';
    private const DATE_FORMAT = 'Y-m-d H:i';
    /**
     * @var \DateTimeImmutable|null
     */
    private $absolute_date;

    public function importData(array $data): void
    {
        if (!isset($data[self::ABSOLUTE_DATE])) {
            $this->absolute_date = null;
            return;
        }

        $this->absolute_date = new \DateTimeImmutable($data[self::ABSOLUTE_DATE] ?? '');
    }

    public function exportData(): array
    {
        return [
            self::ABSOLUTE_DATE => $this->absolute_date === null
                ? null
                : $this->absolute_date->format(
                    self::DATE_FORMAT
                )
        ];
    }

    public function getAbsoluteDate(): ?\DateTimeImmutable
    {
        return $this->absolute_date;
    }

    public function asFormElement(): Input
    {
        return $this->fieldFactory()
                    ->dateTime(
                        $this->translator()->txt('valid_to'),
                        $this->translator()->txt('valid_to_byline')
                    )
                    ->withRequired(true)
                    ->withValue(
                        $this->absolute_date === null ? '' : $this->absolute_date->format(self::DATE_FORMAT)
                    )
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($value) {
                            $this->absolute_date = $value instanceof \DateTimeImmutable
                                ? $value
                                : new \DateTimeImmutable((string) $value);
                            return $this;
                        })
                    );
    }
}
