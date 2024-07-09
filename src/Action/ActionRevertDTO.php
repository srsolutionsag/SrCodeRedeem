<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
 *
 *********************************************************************/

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
    private Token $token;
    private TokenAssignment $assignment;
    private Action $action;
    private RevokeScheme $revoke_scheme;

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
