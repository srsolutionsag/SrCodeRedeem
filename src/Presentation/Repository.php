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

namespace srag\Plugins\SrCodeRedeem\Presentation;

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Batch\BatchRepository;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Repository
{

    /**
     * @var \ilDBInterface
     */
    private $db;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->db = $container->dic()->database();
    }

    /**
     * @param array $filter_fields
     * @return \ilDBStatement
     */
    protected function buildQueryResult(
        array $filter_fields,
        ?string $order_field = null,
        ?int $page = null,
        ?int $limit = null
    ) : \ilDBStatement {
        $field_list = [
            TokenRepository::TABLE_NAME . '.id' => 'token_id',
            TokenRepository::TABLE_NAME . '.token' => 'token',
            TokenRepository::TABLE_NAME . '.created' => 'created_at',
            TokenRepository::TABLE_NAME_ASSIGNMENT . '.user_id' => 'redeemed_by',
            TokenRepository::TABLE_NAME_ASSIGNMENT . '.redeemed' => 'redeemed_at',
            BatchRepository::TABLE_NAME . '.id' => 'batch_id',
        ];
        $field_list = array_map(function ($field, $alias) {
            return $field . ' AS ' . $alias;
        }, array_keys($field_list), array_values($field_list));

        $query = 'SELECT ' . implode(', ', $field_list) . ' FROM ' . TokenRepository::TABLE_NAME . ' ';
        $query .= 'LEFT JOIN ' . TokenRepository::TABLE_NAME_ASSIGNMENT
            . ' ON ' . TokenRepository::TABLE_NAME . '.id = '
            . TokenRepository::TABLE_NAME_ASSIGNMENT . '.token_id ';

        $query .= 'LEFT JOIN ' . BatchRepository::TABLE_NAME_ASSIGNMENT
            . ' ON ' . BatchRepository::TABLE_NAME_ASSIGNMENT . '.token_id = '
            . TokenRepository::TABLE_NAME . '.id ';

        $query .= 'LEFT JOIN ' . BatchRepository::TABLE_NAME
            . ' ON ' . BatchRepository::TABLE_NAME . '.id = '
            . BatchRepository::TABLE_NAME_ASSIGNMENT . '.batch_id ';

        $filter_queries = [];
        $filter_types = [];
        $filter_values = [];

        // token
        if (isset($filter_fields['token']) && $filter_fields['token'] !== '') {
            $filter_queries[] = 'token = %s';
            $filter_values[] = $filter_fields['token'];
            $filter_types[] = 'text';
        }
        // batch
        if (isset($filter_fields['batch']) && $filter_fields['batch'] !== '') {
            $filter_queries[] = BatchRepository::TABLE_NAME . '.id = %s';
            $filter_values[] = $filter_fields['batch'];
            $filter_types[] = 'integer';
        }
        // redeemed
        if (isset($filter_fields['redeemed']) && $filter_fields['redeemed'] !== '') {
            if ($filter_fields['redeemed'] === 'yes') {
                $filter_queries[] = 'redeemed IS NOT NULL ';
            } else {
                $filter_queries[] = 'redeemed IS NULL ';
            }
        }

        // finish query
        $query .= " WHERE ";
        if (count($filter_queries) > 0) {
            $query .= implode(' AND ', $filter_queries);
        } else {
            $query .= '1';
        }

        if ($order_field !== null) {
            $query .= ' ORDER BY ' . $order_field . ' DESC';
        } else {
            $query .= ' ORDER BY created_at DESC';
        }

        if ($page !== null && $limit !== null) {
            $start = ($page) * $limit;
            $query .= ' LIMIT ' . $start . ', ' . $limit . ' ';
        }

        $res = $this->db->queryF(
            $query,
            $filter_types,
            $filter_values
        );
        return $res;
    }

    /**
     * @return PresentationDTO[]
     */
    public function getFilteredData(
        array $filter_fields,
        string $order_field,
        ?int $page = null,
        ?int $limit = null
    ) : array {
        $res = $this->buildQueryResult($filter_fields, $order_field, $page, $limit);

        $data = [];

        while ($row = $this->db->fetchAssoc($res)) {
            $data[] = new PresentationDTO($row);
        }
        return $data;
    }

    public function getTotal(array $filter_fields) : int
    {
        return $this->buildQueryResult($filter_fields)->numRows();
    }
}
