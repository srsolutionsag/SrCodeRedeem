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

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Translator;
use Psr\Http\Message\ServerRequestInterface;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class FormDependencies
{
    /**
     * @var ServerRequestInterface
     */
    protected $request;
    /**
     * @var \ILIAS\Refinery\Factory
     */
    protected $refinery;
    /**
     * @var \ILIAS\UI\Component\Input\Field\Factory
     */
    protected $field_factory;
    /**
     * @var Translator
     */
    protected $translator;
    /**
     * @var \ILIAS\UI\Factory
     */
    protected $ui_factory;
    /**
     * @var Container
     */
    protected $container;

    public function initFormDependencies(): void
    {
        $this->container = Container::getInstance();
        $this->translator = $this->container->translator();
        $this->ui_factory = $this->container->dic()->ui()->factory();
        $this->field_factory = $this->container->dic()->ui()->factory()->input()->field();
        $this->refinery = $this->container->dic()->refinery();
        $this->request = $this->container->dic()->http()->request();
    }

    public function refinery(): \ILIAS\Refinery\Factory
    {
        return $this->refinery;
    }

    public function field_factory(): \ILIAS\UI\Component\Input\Field\Factory
    {
        return $this->field_factory;
    }

    public function translator(): Translator
    {
        return $this->translator;
    }

    public function ui_factory(): \ILIAS\UI\Factory
    {
        return $this->ui_factory;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function request(): ServerRequestInterface
    {
        return $this->request;
    }

}
