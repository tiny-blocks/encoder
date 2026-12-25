<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder;

use TinyBlocks\Encoder\Exceptions\InvalidDecoding;
use TinyBlocks\Encoder\Internal\Limbs;
use TinyBlocks\Encoder\Internal\Radix;

/**
 * Base62 encoder and decoder backed by a fixed 62-character alphabet.
 */
final readonly class Base62 implements Encoder
{
    private const string ZERO_BYTE = "\x00";
    private const string BASE62_DIGITS = "\x00\x01\x02\x03\x04\x05\x06\x07\x08\x09\x0a\x0b\x0c\x0d\x0e\x0f"
        . "\x10\x11\x12\x13\x14\x15\x16\x17\x18\x19\x1a\x1b\x1c\x1d\x1e\x1f"
        . "\x20\x21\x22\x23\x24\x25\x26\x27\x28\x29\x2a\x2b\x2c\x2d\x2e\x2f"
        . "\x30\x31\x32\x33\x34\x35\x36\x37\x38\x39\x3a\x3b\x3c\x3d";
    private const string BASE62_ALPHABET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';

    private function __construct(private string $payload)
    {
    }

    /**
     * Creates a Base62 encoder for the given value.
     *
     * @param string $value The raw value to encode, or the Base62 string to decode.
     * @return Encoder The Base62 encoder.
     */
    public static function from(string $value): Encoder
    {
        return new Base62(payload: $value);
    }

    public function decode(): string
    {
        $length = strlen($this->payload);

        if ($length !== strspn($this->payload, self::BASE62_ALPHABET)) {
            throw new InvalidDecoding(value: $this->payload);
        }

        $leadingZeros = strspn($this->payload, self::BASE62_ALPHABET[0]);

        if ($leadingZeros === $length) {
            return substr(str_repeat(self::ZERO_BYTE, $length), 1);
        }

        $digits = strtr($this->payload, self::BASE62_ALPHABET, self::BASE62_DIGITS);
        $bytes = Limbs::from(digits: $digits, source: Radix::BASE62, target: Radix::BINARY)->toDigits();

        return sprintf('%s%s', str_repeat(self::ZERO_BYTE, $leadingZeros), $bytes);
    }

    public function encode(): string
    {
        if ($this->payload === '') {
            return '';
        }

        $length = strlen($this->payload);
        $leadingZeros = strspn($this->payload, self::ZERO_BYTE);

        if ($leadingZeros === $length) {
            return str_repeat(self::BASE62_ALPHABET[0], ($length + 1));
        }

        $digits = Limbs::from(digits: $this->payload, source: Radix::BINARY, target: Radix::BASE62)->toDigits();
        $characters = strtr($digits, self::BASE62_DIGITS, self::BASE62_ALPHABET);

        return sprintf('%s%s', str_repeat(self::BASE62_ALPHABET[0], $leadingZeros), $characters);
    }
}
