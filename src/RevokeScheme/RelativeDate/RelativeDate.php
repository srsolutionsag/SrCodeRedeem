<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate;

use srag\Plugins\SrCodeRedeem\RevokeScheme\BaseRevokeScheme;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeOptions;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeType;
use ILIAS\UI\Component\Input\Input;
use srag\Plugins\SrCodeRedeem\Helper\FormElementHelper;
use srag\Plugins\SrCodeRedeem\Translator;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RelativeDate extends BaseRevokeScheme implements RevokeScheme
{
    use FormElementHelper;

    private Options $options;

    public function __construct()
    {
        $this->options = new Options();
    }

    public function getType(): int
    {
        return SchemeType::RELATIVE_DATE;
    }

    public function getOptions(): SchemeOptions
    {
        return $this->options;
    }

    protected function updateOptionByArray(array $data): void
    {
        $this->options->importData($data);
    }

    public function computeExpiryDate(\DateTimeImmutable $from_date): \DateTimeImmutable
    {
        return $from_date->add(\DateInterval::createFromDateString($this->options->getIntervalAsString()));
    }

    public function asFormElement(): Input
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
                        $this->createCustomTrafo(fn($data): self => $this)
                    );
    }

    public function getExpiryDeclaration(Translator $translator): string
    {
        return $this->options->getRelativeDateAsString() . ' ' . $translator->txt(
                'revoke_scheme_relative_date_after_redeem'
            );
    }
}
