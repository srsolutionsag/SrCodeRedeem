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
