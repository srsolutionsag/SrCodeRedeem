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

namespace srag\Plugins\SrCodeRedeem\Action;

use srag\Plugins\SrCodeRedeem\Token\Token;
use srag\Plugins\SrCodeRedeem\Token\TokenAssignment;
use srag\Plugins\SrCodeRedeem\RevokeScheme\RevokeScheme;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class ActionRevertDTO
{
    /**
     * @var Token
     */
    private $token;
    /**
     * @var TokenAssignment
     */
    private $assignment;
    /**
     * @var Action
     */
    private $action;
    /**
     * @var RevokeScheme
     */
    private $revoke_scheme;

    public function __construct(Token $token, TokenAssignment $assignment, Action $action, RevokeScheme $revoke_scheme)
    {
        $this->token = $token;
        $this->assignment = $assignment;
        $this->action = $action;
        $this->revoke_scheme = $revoke_scheme;
    }

    public function getToken(): Token
    {
        return $this->token;
    }

    public function getAssignment(): TokenAssignment
    {
        return $this->assignment;
    }

    public function getAction(): Action
    {
        return $this->action;
    }

    public function getRevokeScheme(): RevokeScheme
    {
        return $this->revoke_scheme;
    }
}
