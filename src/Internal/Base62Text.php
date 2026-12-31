<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder\Internal;

use TinyBlocks\Encoder\Exceptions\InvalidDecoding;

final class Base62Text
{
    private const string DIGITS = "\x00\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0a\x0b\x0c\x0d\x0e\x0f"
        . "\x10\x11\x12\x13\x14\x15\x16\x17\x18\x19\x1a\x1b\x1c\x1d\x1e\x1f"
        . "\x20\x21\x22\x23\x24\x25\x26\x27\x28\x29\x2a\x2b\x2c\x2d\x2e\x2f"
        . "\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39\x3a\x3b\x3c\x3d";
    private const string ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
    private const string ZERO_BYTE = "\x00";

    private function __construct()
    {
    }

    public static function toBytes(string $text): string
    {
        $length = strlen($text);

        if ($length !== strspn($text, self::ALPHABET)) {
            throw new InvalidDecoding(value: $text);
        }

        $leadingZeros = strspn($text, self::ALPHABET[0]);

        if ($leadingZeros === $length) {
            return substr(str_repeat(self::ZERO_BYTE, $length), 1);
        }

        $digits = strtr($text, self::ALPHABET, self::DIGITS);
        $template = '%s%s';

        return sprintf(
            $template,
            str_repeat(self::ZERO_BYTE, $leadingZeros),
            Magnitude::fromDigits(digits: $digits)->toBytes()
        );
    }

    public static function fromBytes(string $bytes): string
    {
        if ($bytes === '') {
            return '';
        }

        $length = strlen($bytes);
        $leadingZeros = strspn($bytes, self::ZERO_BYTE);

        if ($leadingZeros === $length) {
            return str_repeat(self::ALPHABET[0], ($length + 1));
        }

        $digits = Magnitude::fromBytes(bytes: $bytes)->toDigits();
        $template = '%s%s';

        return sprintf(
            $template,
            str_repeat(self::ALPHABET[0], $leadingZeros),
            strtr($digits, self::DIGITS, self::ALPHABET)
        );
    }
}
