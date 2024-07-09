<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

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
    private ActionForm $action_form;
    private RevokeSchemeForm $validity_form;

    public function __construct(
        ActionForm $formAction_form,
        RevokeSchemeForm $validity_form,
        ?string $action = null
    ) {
        parent::__construct($action, $this->translator()->txt('create_tokens'));
        $this->action_form = $formAction_form;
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
                                  $this->createCustomTrafo(fn ($data) => $data[0])
                              ),
            $this->validity_form->asSection()
                                ->withAdditionalTransformation(
                                    $this->createCustomTrafo(fn ($data) => $data[0])
                                ),
        ];

        return $this->fieldFactory()
                    ->section(
                        $inputs,
                        $this->translator()->txt('create_tokens')
                    );
    }
}
