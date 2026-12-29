# Encoder

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/encoder/blob/main/LICENSE)

Documentation: [tiny-blocks.github.io/encoder](https://tiny-blocks.github.io/encoder/)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Creating](#creating)
        - [from](#from)
    + [Converting](#converting)
        - [encode](#encode)
        - [decode](#decode)
        - [Untrusted input](#untrusted-input)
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

It requires a 64-bit build of PHP and no extension.

## How to use

`Base62` implements the `Encoder` interface, which has the methods `encode` and `decode`. Depend on the interface in
your own classes.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$encoded = Base62::from(value: 'Hello world!')->encode();
$decoded = Base62::from(value: $encoded)->decode();

echo $encoded; # T8dgcjRGuYUueWht
echo $decoded; # Hello world!
```

The short examples below use the same imports.

### Creating

#### from

Takes the raw value to encode, or the Base62 text to decode. The value is only checked by [decode](#decode).

### Converting

#### encode

Returns the Base62 text of the raw value. Leading zero bytes are kept, and an empty value gives an empty text.

```php
Base62::from(value: hex2bin('00ff'))->encode(); # 047
```

#### decode

Returns the raw value of a Base62 text. The digits are `0-9A-Za-z`, in this order. A text written in another order, or
with its letter case changed, gives other bytes, not an error.

```php
Base62::from(value: 'T8dgcjRGuYUueWht')->decode(); # Hello world!
```

Raises `TinyBlocks\Encoder\Exceptions\InvalidDecoding` when the text has a character that is not a digit or a letter.
The message carries the rejected text, so do not log it when the text may be a secret.

#### Untrusted input

**`encode` and `decode` set no limit on the length**, and the time they take grows with the square of it. Refuse a text
longer than the application expects, so a request cannot keep the processor busy. The text of a 20-byte identifier, for
example, never has more than 27 characters.

```php
$token = 'T8dgcjRGuYUueWht';
strlen($token) <= 27 ? Base62::from(value: $token)->decode() : null; # Hello world!
```

## License

**Encoder** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
