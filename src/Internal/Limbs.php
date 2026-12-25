<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder\Internal;

final readonly class Limbs
{
    private function __construct(private array $limbs, private Radix $radix)
    {
    }

    public static function from(string $digits, Radix $source, Radix $target): Limbs
    {
        $limbs = [];
        $sourceSize = $source->limbSize();
        $targetSize = $target->limbSize();
        $digitsPerLimb = $source->digitsPerLimb();
        $padding = str_repeat("\x00", ($digitsPerLimb - (strlen($digits) % $digitsPerLimb)));

        foreach (str_split(sprintf('%s%s', $padding, $digits), $digitsPerLimb) as $group) {
            $carry = $source->limb(digits: $group);

            foreach ($limbs as $index => $limb) {
                $accumulated = (($limb * $sourceSize) + $carry);
                $limbs[$index] = ($accumulated % $targetSize);
                $carry = intdiv($accumulated, $targetSize);
            }

            while ($carry > 0) {
                $limbs[] = ($carry % $targetSize);
                $carry = intdiv($carry, $targetSize);
            }
        }

        return new Limbs(limbs: $limbs, radix: $target);
    }

    public function toDigits(): string
    {
        $digits = [];
        $digitsPerLimb = $this->radix->digitsPerLimb();

        foreach ($this->limbs as $limb) {
            for ($position = 0; $position < $digitsPerLimb; $position++) {
                $digits[] = chr($limb % $this->radix->value);
                $limb = intdiv($limb, $this->radix->value);
            }
        }

        return strrev(rtrim(implode('', $digits), "\x00"));
    }
}
