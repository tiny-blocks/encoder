# Encoder

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/encoder/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Base62](#base62)
    + [Encoder](#encoder-1)
* [License](#license)
* [Contributing](#contributing)

## Overview

[Encoder](https://tiny-blocks.github.io/encoder/) turns any string, binary data included, into Base62 and back. Base62
uses only digits and letters, so the result is compact and safe in a URL without escaping.

Encoding is not encryption. Anyone can decode the value.

## Installation

```bash
composer require tiny-blocks/encoder
```

It requires a 64-bit build of PHP and no extension.

## How to use

Create a `Base62` from a value, then encode it or decode it.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Encoder\Base62;

$encoded = Base62::from(value: 'Hello world!')->encode();
$decoded = Base62::from(value: $encoded)->decode();

$encoded; # T8dgcjRGuYUueWht
$decoded; # Hello world!
```

The short examples below use the classes of the same namespace, `TinyBlocks\Encoder`.

The exceptions are in `TinyBlocks\Encoder\Exceptions`.

### Base62

Encodes and decodes Base62. It implements [Encoder](#encoder-1), which has the methods `encode` and `decode`.

The digits are `0-9A-Za-z`, in this order. A text written in another order, or with its letter case changed, gives other
bytes, not an error.

**`encode` and `decode` set no limit on the length**, and the time they take grows with the square of it. Refuse a text
longer than the application expects, so a request cannot keep the processor busy. The text of a 20-byte identifier, for
example, never has more than 27 characters.

```php
$token = 'T8dgcjRGuYUueWht';
strlen($token) <= 27 ? Base62::from(value: $token)->decode() : null; # Hello world!
```

#### Base62::from

Creates an [Encoder](#encoder-1) from the raw value to encode, or from the Base62 text to decode. The value is only
checked by [Encoder::decode](#encoderdecode).

```php
Base62::from(value: 'Hello world!')->encode(); # T8dgcjRGuYUueWht
```

### Encoder

The interface of an encoder. Depend on it in your own classes. [Base62](#base62) implements it.

#### Encoder::encode

Returns the encoded text of the raw value. In Base62, the leading zero bytes are kept, and an empty value gives an empty
text.

```php
Base62::from(value: hex2bin('00ff'))->encode(); # 047
```

#### Encoder::decode

Returns the raw value of an encoded text.

```php
Base62::from(value: 'T8dgcjRGuYUueWht')->decode(); # Hello world!
```

Raises `InvalidDecoding` when the text has a character that is not a digit or a letter. The message carries the rejected
text, so do not log it when the text may be a secret.

## License

**Encoder** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
