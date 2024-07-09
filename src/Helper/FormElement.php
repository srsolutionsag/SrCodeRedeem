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

use ILIAS\UI\Component\Input\Field\Input;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
interface FormElement
{
    /**
     * @description The form element should return the "item" being edited or created directly as an object using "withAdditionalTransformation"
     */
    public function asFormElement(): Input;
}
