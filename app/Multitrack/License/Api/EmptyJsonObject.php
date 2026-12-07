<?php

declare(strict_types=1);

namespace App\Multitrack\License\Api;

use JsonSerializable;
use stdClass;

/** Encodes as {} rather than []. */
final readonly class EmptyJsonObject implements JsonSerializable
{
    public function jsonSerialize(): stdClass
    {
        return new stdClass();
    }
}
