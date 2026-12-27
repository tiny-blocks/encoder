<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder\Internal;

final readonly class Magnitude
{
    private const int BASE = 62;
    private const string ZERO = "\x00";
    private const int WORD_BITS = 32;
    private const int WORD_MASK = 0xFFFFFFFF;
    private const int GROUP_SIZE = (self::BASE ** 5);
    private const int WORD_BYTES = 4;
    private const int GROUP_DIGITS = 5;

    private function __construct(private string $bytes)
    {
    }

    public static function fromBytes(string $bytes): Magnitude
    {
        return new Magnitude(bytes: ltrim($bytes, self::ZERO));
    }

    public static function fromDigits(string $digits): Magnitude
    {
        $words = [];
        $padding = ((self::GROUP_DIGITS - (strlen($digits) % self::GROUP_DIGITS)) % self::GROUP_DIGITS);
        $length = (strlen($digits) + $padding);
        $digitValues = unpack('C*', str_pad($digits, $length, self::ZERO, STR_PAD_LEFT));

        for ($position = 0; $position < $length; $position += self::GROUP_DIGITS) {
            $size = count($words);
            $carry = (($digitValues[($position + 1)] * (self::BASE ** 4))
                + ($digitValues[($position + 2)] * (self::BASE ** 3))
                + ($digitValues[($position + 3)] * (self::BASE ** 2))
                + ($digitValues[($position + 4)] * self::BASE)
                + $digitValues[($position + 5)]);

            for ($index = 0; $index < $size; $index++) {
                $accumulated = (($words[$index] * self::GROUP_SIZE) + $carry);
                $words[$index] = ($accumulated & self::WORD_MASK);
                $carry = ($accumulated >> self::WORD_BITS);
            }

            $words[] = $carry;
        }

        return Magnitude::fromBytes(bytes: pack('N*', ...array_reverse($words)));
    }

    public function toBytes(): string
    {
        return $this->bytes;
    }

    public function toDigits(): string
    {
        $digits = [];
        $padding = ((self::WORD_BYTES - (strlen($this->bytes) % self::WORD_BYTES)) % self::WORD_BYTES);
        $length = (strlen($this->bytes) + $padding);
        $words = unpack('N*', str_pad($this->bytes, $length, self::ZERO, STR_PAD_LEFT));
        $size = intdiv($length, self::WORD_BYTES);
        $first = 1;

        while ($first <= $size) {
            $group = 0;

            for ($index = $first; $index <= $size; $index++) {
                $accumulated = (($group << self::WORD_BITS) | $words[$index]);
                $words[$index] = intdiv($accumulated, self::GROUP_SIZE);
                $group = ($accumulated - ($words[$index] * self::GROUP_SIZE));
            }

            array_push(
                $digits,
                ($group % self::BASE),
                (intdiv($group, self::BASE) % self::BASE),
                (intdiv($group, (self::BASE ** 2)) % self::BASE),
                (intdiv($group, (self::BASE ** 3)) % self::BASE),
                intdiv($group, (self::BASE ** 4))
            );

            if ($words[$first] === 0) {
                $first++;
            }
        }

        return strrev(rtrim(pack('C*', ...$digits), self::ZERO));
    }
}
