<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem\Token;

use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Batch\BatchRepository;
use srag\Plugins\SrCodeRedeem\Action\Action;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;
use srag\Plugins\SrCodeRedeem\Container;
use Psr\Http\Message\ServerRequestInterface;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class TokenBuilder
{
    private TokenRepository $token_repository;
    private ActionRepository $action_repository;
    private RevokeSchemeRepository $revoke_scheme_repository;
    private BatchRepository $batch_repository;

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
