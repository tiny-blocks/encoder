# Encoder

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/encoder/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Encoding and decoding](#encoding-and-decoding)
    + [Handling invalid input](#handling-invalid-input)
    + [Decoding untrusted input](#decoding-untrusted-input)
* [License](#license)
* [Contributing](#contributing)

## Overview

Encodes any string, binary data included, to Base62 and back. Base62 uses only digits and letters, so the result is
compact and safe in a URL without escaping.

Encoding is not encryption. Anyone can decode the value.

## Installation

```bash
composer require tiny-blocks/encoder
```

A 64-bit build of PHP is required.

## How to use

### Encoding and decoding

`Base62::from()` takes the raw value to encode, or the Base62 text to decode. It returns an `Encoder`, the interface to
depend on in your own classes.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

Base62::from(value: 'Hello world!')->encode();     # T8dgcjRGuYUueWht
Base62::from(value: 'T8dgcjRGuYUueWht')->decode(); # Hello world!
```

The text is case-sensitive, so changing its letter case changes the decoded value.

### Handling invalid input

`decode()` raises `InvalidDecoding` when the text has a character that is not a digit or a letter.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;
use TinyBlocks\Encoder\Exceptions\InvalidDecoding;

try {
    Base62::from(value: 'invalid_value')->decode();
} catch (InvalidDecoding $exception) {
    echo $exception->getMessage(); # The value <invalid_value> could not be decoded.
}
```

The message carries the rejected text. Do not log it when the text may be a secret.

### Decoding untrusted input

`encode()` and `decode()` set no limit on the length, and the time they take grows with the square of it. Refuse a text
longer than the application expects before decoding it, so a request cannot keep the processor busy.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$token = 'T8dgcjRGuYUueWht';

# An identifier of 20 bytes never needs more than 27 characters.
$identifier = strlen($token) <= 27 ? Base62::from(value: $token)->decode() : null;

echo $identifier; # Hello world!
```

## License

**Encoder** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
