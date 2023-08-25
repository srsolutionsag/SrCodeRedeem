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

use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeScheme;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeType;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use srag\Plugins\SrCodeRedeem\Translator;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RelativeDate extends BaseRevokeScheme implements RevokeScheme
{
    use FormElementHelper;

    /**
     * @var Options
     */
    private $options;

    public function __construct()
    {
        $this->options = new Options();
    }

    public function getType() : int
    {
        return SchemeType::RELATIVE_DATE;
    }

    public function getOptions() : SchemeOptions
    {
        return $this->options;
    }

    protected function updateOptionByArray(array $data) : void
    {
        $this->options->importData($data);
    }

    public function computeExpiryDate(\DateTimeImmutable $from_date) : \DateTimeImmutable
    {
        return $from_date->add(\DateInterval::createFromDateString($this->options->getIntervalAsString()));
    }

    public function asFormElement() : Input
    {
        return $this->fieldFactory()
                    ->group(
                        [
                            $this->fieldFactory()
                                 ->section(
                                     [],
                                     '',
                                     $this->translator()->txt('revoke_scheme_' . $this->getType() . '_byline')
                                 )
                            ,
                            $this->options->asFormElement()
                        ],
                        $this->translator()->txt('revoke_scheme_' . $this->getType())
                    )
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($data) {
                            return $this;
                        })
                    );
    }

    public function getExpiryDeclaration(Translator $translator) : string
    {
        return $this->options->getRelativeDateAsString() . ' ' . $translator->txt('revoke_scheme_relative_date_after_redeem');
    }
}
