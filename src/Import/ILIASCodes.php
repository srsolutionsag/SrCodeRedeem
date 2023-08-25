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

namespace srag\Plugins\SrCodeRedeem\Import;

use srag\Plugins\SrCodeRedeem\Container;
use srag\Plugins\SrCodeRedeem\Action\Type;
use srag\Plugins\SrCodeRedeem\RevokeScheme\SchemeType;
use srag\Plugins\SrCodeRedeem\RevokeScheme\Unit;
use srag\Plugins\SrCodeRedeem\Batch\Batch;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 * @internal
 */
class ILIASCodes
{

    /**
     * @var Container
     */
    private $container;
    /**
     * @var \ilDBInterface
     */
    private $db;
    /**
     * @var int|null
     */
    private $count = null;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Token\TokenRepository
     */
    private $token_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Batch\BatchRepository
     */
    private $batch_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionRepository
     */
    private $action_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionFactory
     */
    private $action_factory;
    /**
     * @var \srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository
     */
    private $revoke_scheme_repository;
    /**
     * @var bool
     */
    private $delete_core_codes = true;

    private $created_actions = [];

    public function __construct()
    {
        $this->container = Container::getInstance();
        $this->db = $this->container->dic()->database();
        $this->token_repository = $this->container->repositories()->tokens();
        $this->batch_repository = $this->container->repositories()->batches();
        $this->action_repository = $this->container->repositories()->actions();
        $this->revoke_scheme_repository = $this->container->repositories()->revokeSchemes();
        $this->action_factory = $this->container->actionFactory();
    }

    public function count() : int
    {
        if ($this->count !== null) {
            return $this->count;
        }
        return $this->count = $this->db->query(
            'SELECT code FROM reg_registration_codes WHERE used = 0'
        )->numRows();
    }

    public function has() : bool
    {
        return $this->count() > 0;
    }

    public function migrate(?RevokeScheme $override_revoke_scheme = null) : void
    {
        $res = $this->db->query('SELECT * FROM reg_registration_codes WHERE used = 0');

        if ($override_revoke_scheme !== null) {
            $override_revoke_scheme = $this->revoke_scheme_repository->store($override_revoke_scheme);
        }

        $reference = 'ILIAS-Import ' . date('Y-m-d H:i:s');

        // find next batch of tokens
        $next_batch = $this->batch_repository->createNext(
            $reference,
            Batch::CONTEXT_CORE_IMPORT
        );

        while ($row = $this->db->fetchAssoc($res)) {
            $token_string = $row['code'] ?? '';
            if (empty($token_string)) {
                continue;
            }
            $token = $this->token_repository->store(
                $this->token_repository->new($token_string)
            );
            $this->batch_repository->assign($token, $next_batch);

            // global role
            $role = (int) ($row['role'] ?? 0);
            // add local roles if possible
            $local_roles = array_map('intval', explode(';', $row['role_local'] ?? ''));
            $all_roles = array_merge([$role], $local_roles);
            sort($all_roles);
            $imploded_roles = implode(',', $all_roles);
            // reduce duplicated actions
            if (isset($this->created_actions[$imploded_roles])) {
                $action = $this->created_actions[$imploded_roles];
            } else {
                $action = $this->action_factory->createByActionType(
                    Type::ASSIGN_ROLES,
                    ['role_ids' => $all_roles]
                );
                $action = $this->created_actions[$imploded_roles] = $this->action_repository->store($action);
            }

            if ($override_revoke_scheme !== null) {
                $revoke_scheme = $override_revoke_scheme;
            } else {
                switch ($row['alimit'] ?? '') {
                    case 'relative':
                        $limit = unserialize($row['alimitdt'], ['allowed_classes' => false]);
                        $months = (int) ($limit['m'] ?? 0);
                        $days = (int) ($limit['d'] ?? 0);
                        $years = (int) ($limit['y'] ?? 0);

                        if ($days > 0 || $years > 0) {
                            continue 2; // cannot handle other cases at the moment
                        }

                        $revoke_scheme = $this->container->revokeSchemeFactory()->createBySchemeType(
                            SchemeType::RELATIVE_DATE,
                            ["amount" => $months, "unit" => Unit::MONTHS]
                        );
                        break;
                    case 'absolute':
                        $revoke_scheme = $this->container->revokeSchemeFactory()->createBySchemeType(
                            SchemeType::ABSOLUTE_DATE,
                            ['absolute_date' => $row['alimitdt'] ?? '']
                        );
                        break;
                    case 'unlimited':
                    case '':
                        $revoke_scheme = $this->container->revokeSchemeFactory()->createBySchemeType(
                            SchemeType::UNLIMITED,
                            ['checked' => true]
                        );
                        break;
                    default:
                        continue 2; // cannot handle other cases at the moment
                }
                $revoke_scheme = $this->revoke_scheme_repository->store($revoke_scheme);
            }

            $this->action_repository->assign($token, $action);
            $this->revoke_scheme_repository->assign($revoke_scheme, $action);

            if ($this->delete_core_codes) {
                $this->db->manipulateF(
                    'DELETE FROM reg_registration_codes WHERE code_id = %s',
                    ['integer'],
                    [$row['code_id']]
                );
            }
        }
    }
}
