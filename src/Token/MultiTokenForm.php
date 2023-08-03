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

namespace srag\Plugins\SrCodeRedeem\Token;

use srag\Plugins\SrCodeRedeem\Action\ActionForm;
use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeForm;
use ILIAS\UI\Component\Input\Field\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class MultiTokenForm extends BaseForm
{
    /**
     * @var ActionForm
     */
    private $action_form;
    /**
     * @var RevokeSchemeForm
     */
    private $validity_form;

    public function __construct(
        ActionForm $action_form,
        RevokeSchemeForm $validity_form,
        ?string $action = null
    ) {
        parent::__construct($action, $this->translator()->txt('create_tokens'));
        $this->action_form = $action_form;
        $this->validity_form = $validity_form;
    }

    public function asFormElement(): Input
    {
        $inputs = [
            $this->fieldFactory()
                 ->numeric(
                     $this->translator()->txt('number_of_tokens'),
                     $this->translator()->txt('number_of_tokens_byline')
                 )
                 ->withRequired(true),
            $this->fieldFactory()
                 ->text(
                     $this->translator()->txt('reference'),
                     $this->translator()->txt('reference_byline')
                 ),
            $this->action_form->asSection()
                              ->withAdditionalTransformation(
                                  $this->createCustomTrafo(function ($data) {
                                      return $data[0];
                                  })
                              ),
            $this->validity_form->asSection()
                                ->withAdditionalTransformation(
                                    $this->createCustomTrafo(function ($data) {
                                        return $data[0];
                                    })
                                ),
        ];

        return $this->fieldFactory()
                    ->section(
                        $inputs,
                        $this->translator()->txt('create_tokens')
                    );
    }
}
