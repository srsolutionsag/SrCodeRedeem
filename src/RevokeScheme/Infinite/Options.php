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

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\Infinite;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeSchemeOption;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Options extends BaseRevokeSchemeOption implements SchemeOptions
{
    use FormElementHelper;

    private const CHECKED = 'checked';
    /**
     * @var bool
     */
    private $checked = false;

    public function importData(array $data) : void
    {
        // nothing to do
        $this->checked = (bool) $data[self::CHECKED];
    }

    public function exportData() : array
    {
        return [
            self::CHECKED => $this->checked
        ];
    }

    public function asFormElement() : Input
    {
        return $this->fieldFactory()
                    ->checkbox(
                        $this->translator()->txt('check_unlimited'),
                        $this->translator()->txt('check_unlimited_byline')
                    )
                    ->withRequired(true)
                    ->withValue($this->checked)
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($value) {
                            $this->checked = (bool) $value;
                            return $this;
                        })
                    );
    }
}
