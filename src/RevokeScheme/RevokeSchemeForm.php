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

use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use srag\Plugins\SrCodeRedeem\RevokeScheme\AbsoluteDate\AbsoluteDate;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RelativeDate\RelativeDate;
use ILIAS\UI\Component\Input\Field\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RevokeSchemeForm extends BaseForm
{
    /**
     * @var RevokeScheme
     */
    private $scheme;
    /**
     * @var RevokeSchemeRepository
     */
    private $revoke_scheme_repository;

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
                                $this->createCustomTrafo(function ($data) {
                                    $this->scheme = $data;
                                })
                            ),
                            $absolute_date->getType() => $absolute_date->asFormElement()->withAdditionalTransformation(
                                $this->createCustomTrafo(function ($data) {
                                    $this->scheme = $data;
                                })
                            )

                        ],
                        $this->translator()->txt('scheme'),
                        $this->translator()->txt('scheme_byline')
                    )
                    ->withValue($this->scheme->getType())
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($data) {
                            return $this->scheme; // FSX remove
                            return $this->revoke_scheme_repository->store($this->scheme);
                        })
                    );
    }
}
