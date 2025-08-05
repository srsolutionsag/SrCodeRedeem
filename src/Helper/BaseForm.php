<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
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

    public function __construct(
        protected ?string $form_action = null,
        protected ?string $title = null
    ) {
        $this->getFormDependencies();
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
        $elements = $as_form_element instanceof Section ? $as_form_element->getInputs() : [$as_form_element];

        return $this->getFormDependencies()->ui_factory()->input()->container()->form()->standard(
            $this->form_action,
            $elements
        );
    }

    public function asFormAsString(): string
    {
        return $this->getFormDependencies()->ui_renderer()->render(
            $this->asForm()
        );
    }

}
