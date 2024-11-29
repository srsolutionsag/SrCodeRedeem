<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\RevokeScheme;

use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate\AbsoluteDate;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate\RelativeDate;
use ILIAS\UI\Component\Input\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RevokeSchemeForm extends BaseForm
{
    private RevokeScheme $scheme;
    private RevokeSchemeRepository $revoke_scheme_repository;

    public function __construct(
        ?RevokeScheme $revoke_scheme = null,
        ?string $action = null,
        ?string $title = null
    ) {
        parent::__construct($action, $title);
        $this->revoke_scheme_repository = $this->getFormDependencies()->container()->repositories()->revokeSchemes();
        $this->scheme = $revoke_scheme ?? $this->revoke_scheme_repository->blank();
        $this->title = $title ?? $this->translator()->txt('revoke_scheme');
    }

    public function asFormElement(): Input
    {
        // $never = new Never(); maybe later
        $absolute_date = new AbsoluteDate();
        $relative_date = new RelativeDate();

        return $this->fieldFactory()
                    ->switchableGroup(
                        [
                            $relative_date->getType() => $relative_date->asFormElement()->withAdditionalTransformation(
                                $this->createCustomTrafo(function ($data): void {
                                    $this->scheme = $data;
                                })
                            ),
                            $absolute_date->getType() => $absolute_date->asFormElement()->withAdditionalTransformation(
                                $this->createCustomTrafo(function ($data): void {
                                    $this->scheme = $data;
                                })
                            )

                        ],
                        $this->translator()->txt('scheme'),
                        $this->translator()->txt('scheme_byline')
                    )
                    ->withValue($this->scheme->getType())
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($data): RevokeScheme {
                            return $this->scheme; // FSX remove
                            return $this->revoke_scheme_repository->store($this->scheme);
                        })
                    );
    }
}
