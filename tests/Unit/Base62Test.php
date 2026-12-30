<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Encoder\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Encoder\Base62;
use TinyBlocks\Encoder\Exceptions\InvalidDecoding;

final class Base62Test extends TestCase
{
    #[DataProvider('providerForDecoding')]
    public function testWhenDecodingThenReturnsOriginalValue(string $value, string $expected): void
    {
        /** @Given a Base62 encoded string */
        $encoded = $value;

        /** @When decoding the encoded string using Base62 */
        $actual = Base62::from(value: $encoded)->decode();

        /** @Then the decoded value matches the original payload */
        self::assertEquals($expected, $actual);
    }

    #[DataProvider('providerForFixedVectors')]
    public function testWhenDecodingFixedVectorThenReturnsItsBytes(string $encoded, string $hexadecimal): void
    {
        /** @Given the Base62 text of a value with a known hexadecimal form */

        /** @When decoding the text */
        $actual = Base62::from(value: $encoded)->decode();

        /** @Then the bytes match the hexadecimal form */
        self::assertSame($hexadecimal, bin2hex($actual));
    }

    #[DataProvider('providerForEncoding')]
    public function testWhenEncodingThenReturnsBase62Representation(string $value, string $expected): void
    {
        /** @Given a raw string value */
        $payload = $value;

        /** @When encoding the payload using Base62 */
        $actual = Base62::from(value: $payload)->encode();

        /** @Then the encoded representation matches the expected Base62 string */
        self::assertEquals($expected, $actual);
    }

    #[DataProvider('providerForFixedVectors')]
    public function testWhenEncodingFixedVectorThenReturnsItsBase62Text(string $encoded, string $hexadecimal): void
    {
        /** @Given a value with a known Base62 text */

        /** @When encoding its bytes */
        $actual = Base62::from(value: (string)hex2bin($hexadecimal))->encode();

        /** @Then the text matches the known one */
        self::assertSame($encoded, $actual);
    }

    public function testWhenDecodingValueWithLineBreakThenMessageStaysOnOneLine(): void
    {
        /** @Given a payload that starts a second line and ends with a control character */
        $payload = "Hello\r\nworld\x7f";

        /** @Then an InvalidDecoding exception should be thrown */
        $this->expectException(InvalidDecoding::class);

        /** @And its message describes the payload on one line */
        $this->expectExceptionMessage('The value <Hello\r\nworld\177> could not be decoded.');

        /** @When attempting to decode the invalid payload */
        Base62::from(value: $payload)->decode();
    }

    #[DataProvider('providerForRoundTripWithAllZeroBytes')]
    public function testWhenRoundTrippingAllZeroBytesThenReturnsOriginalPayload(string $value): void
    {
        /** @Given a binary payload containing only zero bytes */
        $payload = $value;

        /** @When round-tripping the payload through encode and decode */
        $decoded = Base62::from(value: Base62::from(value: $payload)->encode())->decode();

        /** @Then the decoded payload matches the original binary payload */
        self::assertEquals($payload, $decoded);
    }

    public function testWhenDecodingValueWithBackslashThenInvalidDecodingIsThrown(): void
    {
        /** @Given a payload containing a backslash that is not in the Base62 alphabet */
        $payload = '\\A';

        /** @Then an InvalidDecoding exception describing the payload should be thrown */
        $this->expectException(InvalidDecoding::class);
        $this->expectExceptionMessage(sprintf('The value <%s> could not be decoded.', $payload));

        /** @When attempting to decode the invalid payload */
        Base62::from(value: $payload)->decode();
    }

    #[DataProvider('providerForRoundTripWithLeadingZeroBytes')]
    public function testWhenRoundTrippingPayloadWithLeadingZeroBytesThenReturnsOriginalPayload(string $value): void
    {
        /** @Given a binary payload with leading zero bytes */
        $payload = $value;

        /** @When round-tripping the payload through encode and decode */
        $decoded = Base62::from(value: Base62::from(value: $payload)->encode())->decode();

        /** @Then the decoded payload matches the original binary payload */
        self::assertEquals($payload, $decoded);
    }

    public function testWhenDecodingValueWithCharactersOutsideAlphabetThenInvalidDecodingIsThrown(): void
    {
        /** @Given a binary payload containing characters outside the Base62 alphabet */
        $payload = hex2bin('9850EEEC191BF4FF26F99315CE43B0C8');

        /** @Then an InvalidDecoding exception should be thrown */
        $this->expectException(InvalidDecoding::class);

        /** @And its message describes the payload with the binary bytes escaped */
        $this->expectExceptionMessage(
            'The value <\230P\356\354\031\033\364\377&\371\223\025\316C\260\310> could not be decoded.'
        );

        /** @When attempting to decode the invalid payload */
        Base62::from(value: $payload)->decode();
    }

    public static function providerForDecoding(): array
    {
        return [
            'Zero value'         => ['value' => '0', 'expected' => ''],
            'Empty string'       => ['value' => '', 'expected' => ''],
            'Hello world'        => ['value' => 'T8dgcjRGuYUueWht', 'expected' => 'Hello world!'],
            'Leading zeros'      => ['value' => '000001', 'expected' => hex2bin('000000000001')],
            'Two zero bytes'     => ['value' => '000', 'expected' => "\x00\x00"],
            'Numeric string'     => ['value' => '1A0afZkibIAR2O', 'expected' => '1234567890'],
            'Single zero byte'   => ['value' => '00', 'expected' => "\x00"],
            'Single character'   => ['value' => '1', 'expected' => "\001"],
            'Special characters' => ['value' => 'MjehbVgJedVR', 'expected' => '@#$%^&*()']
        ];
    }

    public static function providerForEncoding(): array
    {
        return [
            'Hello world'        => ['value' => 'Hello world!', 'expected' => 'T8dgcjRGuYUueWht'],
            'Empty string'       => ['value' => '', 'expected' => ''],
            'Two zero bytes'     => ['value' => "\x00\x00", 'expected' => '000'],
            'Numeric string'     => ['value' => '1234567890', 'expected' => '1A0afZkibIAR2O'],
            'Special characters' => ['value' => '@#$%^&*()', 'expected' => 'MjehbVgJedVR']
        ];
    }

    public static function providerForFixedVectors(): array
    {
        return [
            'One byte above the alphabet'   => ['encoded' => '10', 'hexadecimal' => '3e'],
            'Third power of the base'       => ['encoded' => '1000', 'hexadecimal' => '03a2f8'],
            'Fourth power of the base'      => ['encoded' => '10000', 'hexadecimal' => 'e17810'],
            'Four bytes, one word'          => ['encoded' => '4gfFC3', 'hexadecimal' => 'ffffffff'],
            'Five bytes, two words'         => ['encoded' => '4gfFC4', 'hexadecimal' => '0100000000'],
            'Block boundary below'          => ['encoded' => 'zzzzz', 'hexadecimal' => '369b13df'],
            'Block boundary exact'          => ['encoded' => '100000', 'hexadecimal' => '369b13e0'],
            'Sixteen bytes identifier'      => [
                'encoded'     => '31Fz4rm0NZd3gQ78F2YLv',
                'hexadecimal' => '0199c0de7b1c7f3a9c552f6f0c1a4e77'
            ],
            'Twenty bytes identifier'       => [
                'encoded'     => 'ujtsYcgvSTl8PAuAdqWYSMnLOv',
                'hexadecimal' => '0669f7efb5a1cd34b5f99d1154fb6853345c9735'
            ],
            'Twenty bytes maximum'          => [
                'encoded'     => 'aWgEPTl1tmebfsQzFP4bxwgy80V',
                'hexadecimal' => 'ffffffffffffffffffffffffffffffffffffffff'
            ],
            'Twenty bytes after four zeros' => [
                'encoded'     => '00005WjYOKJpU2yitJKaOV5b7d',
                'hexadecimal' => '00000000b5a1cd34b5f99d1154fb6853345c9735'
            ],
            'Forty bytes'                   => [
                'encoded'     => 'DqEqN6GAbO4560YnvIkOzCTMQ5PeSKg3KGeYMMNWXsaUcbSR6IDwc9',
                'hexadecimal' => 'a4abd4448c49562d828115d13a1fccea927f52b4d5459297f8b43e42da89238bc13626e43dcb38dd'
            ]
        ];
    }

    public static function providerForRoundTripWithAllZeroBytes(): array
    {
        return [
            'Single zero byte' => ['value' => "\x00"],
            'Two zero bytes'   => ['value' => "\x00\x00"],
            'Eight zero bytes' => ['value' => str_repeat("\x00", 8)]
        ];
    }

    public static function providerForRoundTripWithLeadingZeroBytes(): array
    {
        return [
            'Leading zero bytes 01' => ['value' => hex2bin('0007d8e31da269bf28')],
            'Leading zero bytes 02' => ['value' => hex2bin('000000ff')],
            'Leading zero bytes 03' => ['value' => hex2bin('0000010203040506')]
        ];
    }
}
