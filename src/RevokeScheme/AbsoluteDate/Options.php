<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use ILIAS\UI\Component\Input\Input;
use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeSchemeOption;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Options extends BaseRevokeSchemeOption implements SchemeOptions
{
    use FormElementHelper;

    private const ABSOLUTE_DATE = 'absolute_date';
    private const DATE_FORMAT = 'Y-m-d H:i';
    private ?\DateTimeImmutable $absolute_date = null;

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
                        $this->createCustomTrafo(function ($value): static {
                            $this->absolute_date = $value instanceof \DateTimeImmutable
                                ? $value
                                : new \DateTimeImmutable((string) $value);
                            return $this;
                        })
                    );
    }
}
