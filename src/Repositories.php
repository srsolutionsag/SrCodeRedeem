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
    /**
     * @var TokenRepository
     */
    private $token_repository;
    /**
     * @var ActionRepository
     */
    private $action_repository;
    /**
     * @var RevokeSchemeRepository
     */
    private $revoke_scheme_repository;
    private $presentation_repository;
    private $batch_repository;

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
