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

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate;

use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\RevokeScheme\Unit;
use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeSchemeOption;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Options extends BaseRevokeSchemeOption implements SchemeOptions
{
    use FormElementHelper;

    private const AMOUNT = 'amount';
    private const UNIT = 'unit';

    /**
     * @var int
     */
    private $amount = 42;
    /**
     * @var int
     */
    private $unit = Unit::DAYS;



    public function importData(array $data) : void
    {
        $this->amount = $data[self::AMOUNT] ?? 0;
        $this->unit = $data[self::UNIT] ?? Unit::DAYS;
    }

    public function exportData() : array
    {
        return [
            self::AMOUNT => $this->amount,
            self::UNIT => $this->unit,
        ];
    }

    public function getAmount() : int
    {
        return $this->amount;
    }

    public function getUnit() : int
    {
        return $this->unit;
    }

    public function asFormElement() : Input
    {
        return $this->fieldFactory()
                    ->group(
                        [
                            $this->fieldFactory()
                                 ->numeric(
                                     $this->translator()->txt('valid_for'),
                                     $this->translator()->txt('valid_for_byline')
                                 )
                                 ->withRequired(true)
                                 ->withValue($this->getAmount())
                                 ->withAdditionalTransformation(
                                     $this->createCustomTrafo(function ($value) {
                                         $this->amount = (int) $value;
                                         return $this;
                                     })
                                 )
                            ,
                            $this->fieldFactory()
                                 ->select(
                                     $this->translator()->txt('valid_for_unit'),
                                     [
                                         Unit::DAYS => $this->translator()->txt('valid_for_unit_' . Unit::DAYS),
                                         Unit::WEEKS => $this->translator()->txt('valid_for_unit_' . Unit::WEEKS),
                                         Unit::MONTHS => $this->translator()->txt('valid_for_unit_' . Unit::MONTHS),
                                         Unit::YEARS => $this->translator()->txt('valid_for_unit_' . Unit::YEARS),
                                     ],
                                     $this->translator()->txt('valid_for_unit_byline')
                                 )
                                 ->withRequired(true)
                                 ->withValue($this->getUnit())
                                 ->withAdditionalTransformation(
                                     $this->createCustomTrafo(function ($value) {
                                         $this->unit = (int) $value;
                                         return $this;
                                     })
                                 )
                            ,
                        ]
                    );
    }

    public function getIntervalAsString() : string
    {
        // create a string for DateTime to add the specified amount of time
        return "+" . $this->getRelativeDateAsString();
    }

    public function getRelativeDateAsString() : string
    {
        return $this->amount . " " . Unit::mapUnitForDateTime($this->unit);
    }
}
