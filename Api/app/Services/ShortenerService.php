<?php

declare(strict_types=1);

namespace App\Services;

use Hashids\Hashids;

final readonly class ShortenerService
{
    private Hashids $hashids;

    public function __construct()
    {
        $this->hashids = new Hashids(
            salt: 'my_url_secret_key_78_@aaA',
            minHashLength: 7,
            alphabet: 'XU0EKZyL6A7ftcDTSmiaWlVqRg4Gz2JhHFeQjOpYP5bd3kvunoCr19xNswIM8B'
        );
    }

    public function encode(int $id): string
    {
        if ($id <= 0) {
            throw new \InvalidArgumentException('O ID deve ser um inteiro positivo');
        }

        return $this->hashids->encode($id);
    }

    public function decode(string $urlEncoded): int
    {
        $decodedArray = $this->hashids->decode($urlEncoded);
        if (empty($decodedArray)) {
            throw new \InvalidArgumentException('Hash Inválida');
        }

        return $decodedArray[0];
    }
}
