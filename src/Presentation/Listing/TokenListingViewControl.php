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

namespace srag\Plugins\SrCodeRedeem\Presentation\Listing;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenListingViewControl
{
    private $filter_data = [];
    private $page = 1;
    private $limit = 20;
    /**
     * @var string
     */
    private $order_field;

    public function __construct(array $filter_data, int $page, int $limit)
    {
        $this->filter_data = $filter_data;
        $this->page = $page;
        $this->limit = $limit;
        $this->order_field = 'created';
    }

    public function getFilterData() : array
    {
        return $this->filter_data;
    }

    public function getPage() : int
    {
        return $this->page;
    }

    public function getLimit() : int
    {
        return $this->limit;
    }

    public function getOrderField() : string
    {
        return $this->order_field;
    }
}
