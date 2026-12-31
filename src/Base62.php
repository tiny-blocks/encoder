<?php

declare(strict_types=1);

namespace TinyBlocks\Encoder;

use TinyBlocks\Encoder\Internal\Base62Text;

/**
 * Base62 encoder and decoder with the digits <code>0-9A-Za-z</code>, in this order.
 */
final readonly class Base62 implements Encoder
{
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
        return Base62Text::toBytes(text: $this->payload);
    }

    public function encode(): string
    {
        return Base62Text::fromBytes(bytes: $this->payload);
    }
}
