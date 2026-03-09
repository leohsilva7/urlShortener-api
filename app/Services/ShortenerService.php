<?php

declare(strict_types=1);

namespace App\Services;

use http\Exception\InvalidArgumentException;
use Tuupola\Base62;

final readonly class ShortenerService
{
    private const int MIN_OFFSET = 56_800_235_584;

    public function __construct(private Base62 $base62 = new Base62([
        'characters' => 'xtRaB6w54dCKT2HvkF3Qirycb9NmgWVjDJze8POEShLMopIlYAq07ZuGsXU1nf',
    ])) {}

    public function encode(int $id): string
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('O ID deve ser um int positivo');
        }

        return $this->base62->encodeInteger($id + self::MIN_OFFSET);
    }

    public function decode(string $urlEncoded): int
    {
        $decoded = $this->base62->decodeInteger($urlEncoded);

        return $decoded - self::MIN_OFFSET;
    }
}
