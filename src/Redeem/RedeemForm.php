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

namespace srag\Plugins\SrCodeRedeem\Redeem;

use srag\Plugins\SrCodeRedeem\Helper\BaseForm;
use ILIAS\UI\Component\Input\Field\Input;
use srag\Plugins\SrCodeRedeem\Container;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class RedeemForm extends BaseForm
{
    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    private $token_repository;
    /**
     * @var Container
     */
    private $container;

    public function __construct(?string $action = null, ?string $title = null)
    {
        parent::__construct($action, $title);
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
                            function ($value) {
                                return $this->token_repository->isValidTokenString($value);
                            },
                            $this->translator()->txt('code_invalid')
                        )
                    );
    }
}
