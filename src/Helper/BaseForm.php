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
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Helper;

use ILIAS\UI\Component\Input\Field\Section;
use ILIAS\UI\Component\Input\Container\Form\Standard;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
abstract class BaseForm implements FormElement
{
    use FormElementHelper;

    /**
     * @var string|null
     */
    protected $action;
    /**
     * @var string|null
     */
    protected $title;

    public function __construct(
        ?string $action = null,
        ?string $title = null
    ) {
        $this->getFormDependencies();
        $this->action = $action;
        $this->title = $title;
    }

    public function asSection(): Section
    {
        return $this->fieldFactory()->section(
            [$this->asFormElement()],
            $this->title ?? ''
        );
    }

    public function asForm(): Standard
    {
        $as_form_element = $this->asFormElement();
        if ($as_form_element instanceof Section) {
            $elements = $as_form_element->getInputs();
        } else {
            $elements = [$as_form_element];
        }

        return $this->getFormDependencies()->ui_factory()->input()->container()->form()->standard(
            $this->action,
            $elements
        );
    }
}
