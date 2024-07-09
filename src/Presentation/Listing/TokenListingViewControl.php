<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Presentation\Listing;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenListingViewControl
{
    private array $filter_data;
    private int $page;
    private int $limit;
    private string $order_field = 'created';

    public function __construct(array $filter_data, int $page, int $limit)
    {
        $this->filter_data = $filter_data;
        $this->page = $page;
        $this->limit = $limit;
    }

    public function getFilterData(): array
    {
        return $this->filter_data;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function getOrderField(): string
    {
        return $this->order_field;
    }
}
