<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Redeem;

use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Container;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RedeemForm extends BaseForm
{
    private TokenRepository $token_repository;
    private Container $container;

    public function __construct(?string $form_action = null, ?string $title = null)
    {
        parent::__construct($form_action, $title);
        $this->container = Container::getInstance();
        $this->token_repository = $this->container->repositories()->tokens();
    }

    public function asFormElement(): Input
    {
        return $this->fieldFactory()
                    ->text(
                        $this->translator()->txt('code_field'),
                        $this->translator()->txt('code_field_byline')
                    )
                    ->withRequired(false)
                    ->withAdditionalTransformation(
                        $this->container->dic()->refinery()->custom()->constraint(
                            fn ($value): bool => $this->token_repository->isValidTokenString($value),
                            $this->translator()->txt('code_invalid')
                        )
                    );
    }
}
