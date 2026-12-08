## PHP string helpers

PHP helper class to provide useful string functions.

- [License](#license)
- [Author](#author)
- [Requirements](#requirements)
- [Installation](#installation)
- [Tests](#tests)
- [Usage](#usage)

## License

This project is open source and available under the [MIT License](LICENSE).

## Author

<img src="https://cdn1.onbayfront.com/bfm/brand/bfm-logo.svg" alt="Bayfront Media" width="250" />

- [Bayfront Media homepage](https://www.bayfrontmedia.com?utm_source=github&amp;utm_medium=direct)
- [Bayfront Media GitHub](https://github.com/bayfrontmedia)

## Requirements

- PHP `^8.0` (Tested up to `8.5`)

## Installation

```shell
composer require bayfrontmedia/php-string-helpers
```

## Tests

```shell
composer install
composer test
composer analyse
```

## Usage

- [startWith](#startwith)
- [endWith](#endwith)
- [lowercase](#lowercase)
- [uppercase](#uppercase)
- [titleCase](#titlecase)
- [camelCase](#camelcase)
- [kebabCase](#kebabcase)
- [snakeCase](#snakecase)
- [random](#random)
- [uid](#uid)
- [uuid4](#uuid4)
- [uuid7](#uuid7)
- [isValidUuid](#isvaliduuid)
- [binToUuid](#bintouuid)
- [uuidToBin](#uuidtobin)
- [hasComplexity](#hascomplexity)

Deprecated:

- [has](#has)
- [hasSpace](#hasspace)
- [startsWith](#startswith)
- [endsWith](#endswith)
- [uuid](#uuid)

<hr />

### startWith

**Description:**

Returns string, ensuring that it starts with a given string.

**Parameters:**

- `$string` (string)
- `$start_with` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::startWith($string, 'Hello! ');
```

<hr />

### endWith

**Description:**

Returns string, ensuring that it ends with a given string.

**Parameters:**

- `$string` (string)
- `$end_with` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::endWith($string, ' Goodbye!');
```

<hr />

### lowercase

**Description:**

Converts string to lowercase using a specified character encoding.

See: [https://www.php.net/manual/en/mbstring.supported-encodings.php](https://www.php.net/manual/en/mbstring.supported-encodings.php)

**Parameters:**

- `$string` (string)
- `$encoding = 'UTF-8'` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::lowercase($string);
```

<hr />

### uppercase

**Description:**

Converts string to uppercase using a specified character encoding.

See: [https://www.php.net/manual/en/mbstring.supported-encodings.php](https://www.php.net/manual/en/mbstring.supported-encodings.php)

**Parameters:**

- `$string` (string)
- `$encoding = 'UTF-8'` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::uppercase($string);
```

<hr />

### titleCase

**Description:**

Converts string to title case using a specified character encoding.

See: [https://www.php.net/manual/en/mbstring.supported-encodings.php](https://www.php.net/manual/en/mbstring.supported-encodings.php)

**Parameters:**

- `$string` (string)
- `$encoding = 'UTF-8'` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::titleCase($string);
```

<hr />

### camelCase

**Description:**

Converts string to camel case, removing any non-alpha and non-numeric characters.

**Parameters:**

- `$string` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::camelCase($string);
```

<hr />

### kebabCase

**Description:**

Converts string to kebab case (URL-friendly slug), replacing any non-alpha and non-numeric characters with a hyphen.

Accented Latin letters are replaced with their ASCII equivalents (`é` becomes `e`, `ß` becomes `ss`), and apostrophes (`'`) are removed.

**Parameters:**

- `$string` (string)
- `$lowercase = false` (bool): Convert string to lowercase

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::kebabCase($string);
```

<hr />

### snakeCase

**Description:**

Converts string to snake case, replacing any non-alpha and non-numeric characters with an underscore.

Accented Latin letters are replaced with their ASCII equivalents (`é` becomes `e`, `ß` becomes `ss`).

**Parameters:**

- `$string` (string)
- `$lowercase = true` (bool): Convert string to lowercase

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

echo Str::snakeCase($string);
```

<hr />

### random

**Description:**

Return a random string of specified length and type.

**Note: Returned string is not cryptographically secure.**

**Parameters:**

- `$length = 8` (int)
- `$type = self::RANDOM_TYPE_ALL` (string): Any `RANDOM_TYPE_*` constant

Valid `$type` constants include:

- `RANDOM_TYPE_NONZERO`
- `RANDOM_TYPE_NUMERIC`
- `RANDOM_TYPE_ALPHA`: Alphabetic, upper and lowercase
- `RANDOM_TYPE_ALPHA_LOWER`
- `RANDOM_TYPE_ALPHA_UPPER`
- `RANDOM_TYPE_ALPHANUMERIC`: Alphanumeric, upper and lowercase
- `RANDOM_TYPE_ALPHANUMERIC_LOWER`
- `RANDOM_TYPE_ALPHANUMERIC_UPPER`
- `RANDOM_TYPE_ALL`: Alphanumeric and special characters

Backticks and quotation marks are excluded from special characters.
This does not make the string safe to use in SQL, HTML or a shell command without escaping.

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

echo Str::random(16, Str::RANDOM_TYPE_ALPHANUMERIC);
```

<hr />

### uid

**Description:**

Return a cryptographically secure unique identifier (UID) comprised of lowercase letters and numbers.

**Parameters:**

- `$length = 8` (int)

**Returns:**

- (string)

**Throws:**

- `ValueError`: If `$length` is less than `1`

**Example:**

```php
use Bayfront\StringHelpers\Str;

echo Str::uid(16);
```

<hr />

### uuid4

**Description:**

Return a UUID v4 string.

**Parameters:**

- (None)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

echo Str::uuid4();
```

<hr />

### uuid7

**Description:**

Return a lexicographically sortable UUID v7 string.

**Parameters:**

- (None)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

echo Str::uuid7();
```

<hr />

### isValidUuid

**Description:**

Is string a valid UUID (versions 1-8)?

**Parameters:**

- `$uuid` (string)

**Returns:**

- (boolean)

**Example:**

```php
use Bayfront\StringHelpers\Str;

if (!Str::isValidUuid('9b77a49f-5d5a-4699-a8e0-21d010fdd9bc')) {
    // Do something
}
```

<hr />

### binToUuid

**Description:**

Convert 16 byte binary string to UUID.

**Parameters:**

- `$binary` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$uuid = Str::binToUuid($binary);
```

<hr />

### uuidToBin

**Description:**

Convert UUID to 16 byte binary string.

Returns an empty string (and PHP emits a warning) if the UUID is not hexadecimal.

**Parameters:**

- `$uuid` (string)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$bin = Str::uuidToBin('9b77a49f-5d5a-4699-a8e0-21d010fdd9bc');
```

<hr />

### hasComplexity

**Description:**

Verify input string has a specified complexity.

Lengths and special characters are counted in characters for valid UTF-8 strings, otherwise in bytes.

**Parameters:**

- `$string` (string)
- `$min_length` (int)
- `$max_length` (int): `0` for no max
- `$lowercase` (int): Minimum number of lowercase characters
- `$uppercase` (int): Minimum number of uppercase characters
- `$digits` (int): Minimum number of digits
- `$special_chars` (int): Minimum number of non-alphabetic and non-numeric characters

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\StringHelpers\Str;

if (!Str::hasComplexity('abc123', 8, 32, 1, 1, 1, 1)) {
    // Do something
}
```

<hr />

### ~~has~~

**Description:**

Checks if string contains a case-sensitive needle.

This method has been deprecated in favor of PHP native function `str_contains`.

**Parameters:**

- `$string` (string)
- `$needle` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

if (Str::has($string, 'this')) {

    // Do something

}
```

<hr />

### ~~hasSpace~~

**Description:**

Checks if string contains a space character (`" "`).

This method has been deprecated in favor of PHP native function `str_contains`.

**Parameters:**

- `$string` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

if (Str::hasSpace($string)) {

    // Do something

}
```

<hr />

### ~~startsWith~~

**Description:**

Checks if a string starts with a given case-sensitive string.

This method has been deprecated in favor of PHP native function `str_starts_with`.

**Parameters:**

- `$string` (string)
- `$starts_with` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

if (Str::startsWith($string, 'this')) {

    // Do something

}
```

<hr />

### ~~endsWith~~

**Description:**

Checks if a string ends with a given case-sensitive string.

This method has been deprecated in favor of PHP native function `str_ends_with`.

**Parameters:**

- `$string` (string)
- `$ends_with` (string)

**Returns:**

- (bool)

**Example:**

```php
use Bayfront\StringHelpers\Str;

$string = 'This is a string.';

if (Str::endsWith($string, 'string.')) {

    // Do something

}
```

<hr />

### ~~uuid~~

**Description:**

Return a UUID v4 string.

This method has been deprecated in favor of [Str::uuid4](#uuid4) and [Str::uuid7](#uuid7).

**Parameters:**

- (None)

**Returns:**

- (string)

**Example:**

```php
use Bayfront\StringHelpers\Str;

echo Str::uuid();
```