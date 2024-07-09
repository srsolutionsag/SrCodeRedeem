<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

declare(strict_types=1);

namespace srag\Plugins\SrCodeRedeem;

use srag\Plugins\SrCodeRedeem\Token\TokenRepository;
use srag\Plugins\SrCodeRedeem\Action\ActionRepository;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeSchemeRepository;
use srag\Plugins\SrCodeRedeem\Batch\BatchRepository;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
class Repositories implements Repository
{
    private TokenRepository $token_repository;
    private ActionRepository $action_repository;
    private RevokeSchemeRepository $revoke_scheme_repository;
    private \srag\Plugins\SrCodeRedeem\Presentation\Repository $presentation_repository;
    private BatchRepository $batch_repository;

    public function __construct()
    {
        $this->action_repository = new ActionRepository();
        $this->revoke_scheme_repository = new RevokeSchemeRepository();
        $this->token_repository = new TokenRepository();
        $this->presentation_repository = new \srag\Plugins\SrCodeRedeem\Presentation\Repository();
        $this->batch_repository = new BatchRepository();
    }

    public function presentation(): \srag\Plugins\SrCodeRedeem\Presentation\Repository
    {
        return $this->presentation_repository;
    }

    public function tokens(): TokenRepository
    {
        return $this->token_repository;
    }

    public function actions(): ActionRepository
    {
        return $this->action_repository;
    }

    public function revokeSchemes(): RevokeSchemeRepository
    {
        return $this->revoke_scheme_repository;
    }

    public function preloadTokenStrings(array $token_strings): void
    {
        $this->token_repository->preloadTokenStrings($token_strings);
        $this->action_repository->preloadTokenStrings($token_strings);
        $this->revoke_scheme_repository->preloadTokenStrings($token_strings);
    }

    public function preloadTokenIds(array $token_ids): void
    {
        $this->token_repository->preloadTokenIds($token_ids);
        $this->action_repository->preloadTokenIds($token_ids);
        $this->revoke_scheme_repository->preloadTokenIds($token_ids);
    }

    public function batches(): BatchRepository
    {
        return $this->batch_repository;
    }
}
