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

use ILIAS\Refinery\Factory;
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
     * @var Factory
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

    public function refinery(): Factory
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
