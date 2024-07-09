<?php

/*********************************************************************
 * This Code is licensed under the GPL-3.0 License and is Part of a
 * ILIAS Plugin developed by sr solutions ag in Switzerland.
 *
 * https://sr.solutions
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
