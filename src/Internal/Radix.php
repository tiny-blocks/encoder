<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder\Internal;

enum Radix: int
{
    case BASE62 = 62;
    case BINARY = 256;

    public function limb(string $digits): int
    {
        $limb = 0;
        $length = strlen($digits);

        for ($position = 0; $position < $length; $position++) {
            $limb = (($limb * $this->value) + ord($digits[$position]));
        }

        return $limb;
    }

    public function limbSize(): int
    {
        return match ($this) {
            self::BASE62 => (62 ** 5),
            self::BINARY => (256 ** 4)
        };
    }

    public function digitsPerLimb(): int
    {
        return match ($this) {
            self::BASE62 => 5,
            self::BINARY => 4
        };
    }
}
