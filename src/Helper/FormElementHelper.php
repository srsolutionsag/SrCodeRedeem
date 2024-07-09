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

use ILIAS\Refinery\Transformation;
use ILIAS\UI\Component\Input\Field\Factory;
use srag\Plugins\SrCodeRedeem\Translator;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
trait FormElementHelper
{
    protected function getFormDependencies(): FormDependencies
    {
        static $form_dependencies;
        if ($form_dependencies === null) {
            $form_dependencies = new FormDependencies();
            $form_dependencies->initFormDependencies();
        }
        return $form_dependencies;
    }

    protected function createCustomTrafo(callable $c): Transformation
    {
        return $this->getFormDependencies()->refinery()->custom()->transformation($c);
    }

    public function __toString()
    {
        $this->form_dependencies = null;
        return parent::__toString();
    }

    protected function fieldFactory(): Factory
    {
        return $this->getFormDependencies()->field_factory();
    }

    protected function translator(): Translator
    {
        return $this->getFormDependencies()->translator();
    }
}
