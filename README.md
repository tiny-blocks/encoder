# Encoder

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/encoder/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Using Base62](#using-base62)
    + [Decoding untrusted input](#decoding-untrusted-input)
* [License](#license)
* [Contributing](#contributing)

## Overview

Encodes and decodes arbitrary strings to and from Base62, the alphabet of digits and lower and upper case letters,
which keeps the encoded value compact and safe in a URL. It backs the identifiers of
[ksuid](https://github.com/tiny-blocks/ksuid).

## Installation

```bash
composer require tiny-blocks/encoder
```

It requires a 64-bit build of PHP and no extension.

## How to use

The library provides concrete implementations of the `Encoder` interface, enabling encoding and decoding of data into
specific formats like Base62.

### Using Base62

To encode a value into Base62 format:

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$encoder = Base62::from(value: 'Hello world!');
$encoded = $encoder->encode();

# Output: T8dgcjRGuYUueWht
```

To decode a Base62-encoded value back to its original form:

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$encoder = Base62::from(value: 'T8dgcjRGuYUueWht');
$decoded = $encoder->decode();

# Output: Hello world!
```

If you attempt to decode an invalid Base62 value, an `InvalidDecoding` exception will be thrown:

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;
use TinyBlocks\Encoder\Exceptions\InvalidDecoding;

try {
    $encoder = Base62::from(value: 'invalid_value');
    $decoded = $encoder->decode();
} catch (InvalidDecoding $exception) {
    echo $exception->getMessage();
    # Output: The value <invalid_value> could not be decoded.
}
```

### Decoding untrusted input

`decode` and `encode` accept a value of any length, and set no limit of their own. A Base62 text is one large number, so
the time to convert it grows with the square of its length: an identifier takes microseconds, a thousand characters take
milliseconds, and ten thousand take hundreds of milliseconds. Refuse a text longer than the application expects before
decoding it.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$token = 'ujtsYcgvSTl8PAuAdqWYSMnLOv';

# An identifier of 20 bytes never needs more than 27 characters.
$identifier = strlen($token) <= 27 ? Base62::from(value: $token)->decode() : null;
```

## License

Encoder is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
