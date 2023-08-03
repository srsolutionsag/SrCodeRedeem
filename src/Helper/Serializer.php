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

namespace srag\Plugins\SrCodeRedeem\Helper;

/**
 * @author Fabian Schmid <fabian@sr.solutions>
 */
final class Serializer
{
    public function serialize(array $data): string
    {
        return (string) json_encode($data);
    }

    public function unserialize(string $data): array
    {
        return (array) json_decode($data, true);
    }
}
