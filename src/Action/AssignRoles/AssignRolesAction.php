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

namespace srag\Plugins\SrCodeRedeem\Action\AssignRoles;

use srag\Plugins\SrCodeRedeem\Action\BaseAction;
use srag\Plugins\SrCodeRedeem\Action\Type;
use srag\Plugins\SrCodeRedeem\Action\ActionOptions;
use ILIAS\UI\Component\Input\Field\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class AssignRolesAction extends BaseAction
{

    /**
     * @var AssignRolesOptions
     */
    private $options;

    public function __construct()
    {
        $this->options = new AssignRolesOptions();
    }

    public function getType(): int
    {
        return Type::ASSIGN_ROLES;
    }

    public function getOptions(): ActionOptions
    {
        return $this->options;
    }

    protected function handleData(array $data): void
    {
        //
    }

    public function asFormElement(): Input
    {
        return $this->fieldFactory()
                    ->group(
                        [$this->options->asFormElement()],
                        $this->translator()->txt('action_' . $this->getType())
                    )
                    ->withAdditionalTransformation(
                        $this->createCustomTrafo(function ($v) {
                            return $this;
                        })
                    );
    }
}
