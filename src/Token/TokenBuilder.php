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

namespace srag\Plugins\SrCodeRedeem\Token;

use srag\Plugins\SrCodeRedeem\Action\Action;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;
use srag\Plugins\SrCodeRedeem\Container;
use Psr\Http\Message\ServerRequestInterface;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenBuilder
{

    /**
     * @var TokenRepository
     */
    private $token_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Action\ActionRepository
     */
    private $action_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository
     */
    private $revoke_scheme_repository;
    /**
     * @var \srag\Plugins\SrCodeRedeem\Batch\BatchRepository
     */
    private $batch_repository;

    public function __construct()
    {
        $container = Container::getInstance();
        $this->token_repository = $container->repositories()->tokens();
        $this->action_repository = $container->repositories()->actions();
        $this->revoke_scheme_repository = $container->repositories()->revokeSchemes();
        $this->batch_repository = $container->repositories()->batches();
    }

    public function buildAndStore(
        MultiTokenForm $form,
        ServerRequestInterface $request
    ): bool {
        $data = $form->asForm()->withRequest($request)->getData();
        if ($data === null) {
            return false;
        }
        /** @var Action $action */
        $action = $data[2];
        $action = $this->action_repository->store($action);

        /** @var RevokeScheme $revoke_scheme */
        $revoke_scheme = $data[3];
        $revoke_scheme = $this->revoke_scheme_repository->store($revoke_scheme);

        $this->revoke_scheme_repository->assign(
            $revoke_scheme,
            $action
        );

        // Amount
        $amount = $data[0] ?? 1;
        $reference = $data[1] ?? null;

        $new_batch = $this->batch_repository->createNext(
            $reference
        );

        for ($i = 0; $i < $amount; $i++) {
            $token = $this->token_repository->store(
                $this->token_repository->blank()
            );
            $this->batch_repository->assign(
                $token,
                $new_batch
            );
            $this->action_repository->assign(
                $token,
                $action
            );
        }
        return true;
    }
}
