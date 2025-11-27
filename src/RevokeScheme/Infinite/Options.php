<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\Infinite;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use ILIAS\UI\Component\Input\Input;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeSchemeOption;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Options extends BaseRevokeSchemeOption implements SchemeOptions
{
    use FormElementHelper;

    private const CHECKED = 'checked';
    private bool $checked = false;

    public function importData(array $data): void
    {
        // nothing to do
        $this->checked = (bool) $data[self::CHECKED];
    }

    public function exportData(): array
    {
        return [
            self::CHECKED => $this->checked
        ];
    }

    public function asFormElement(): Input
    {
        return $this->fieldFactory()
                    ->checkbox(
                        $this->translator()->txt('check_unlimited'),
                        $this->translator()->txt('check_unlimited_byline')
                    )
                    ->withRequired(true)
                    ->withValue($this->checked)
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($value): static {
                            $this->checked = (bool) $value;
                            return $this;
                        })
                    );
    }
}
