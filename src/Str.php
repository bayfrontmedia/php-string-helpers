<?php

namespace Bayfront\StringHelpers;

use ValueError;

class Str
{

    /**
     * Returns string, ensuring that it starts with a given string.
     *
     * @param string $string
     * @param string $start_with
     * @return string
     */
    public static function startWith(string $string, string $start_with = ''): string
    {
        if (!str_starts_with($string, $start_with)) {
            return $start_with . $string;
        }

        return $string;
    }

    /**
     * Returns string, ensuring that it ends with a given string.
     *
     * @param string $string
     * @param string $end_with
     * @return string
     */
    public static function endWith(string $string, string $end_with = ''): string
    {
        if (!str_ends_with($string, $end_with)) {
            return $string . $end_with;
        }

        return $string;
    }

    /**
     * Converts string to lowercase using a specified character encoding.
     *
     * See: https://www.php.net/manual/en/mbstring.supported-encodings.php
     *
     * @param string $string
     * @param string $encoding
     * @return string
     */
    public static function lowercase(string $string, string $encoding = 'UTF-8'): string
    {
        return mb_convert_case($string, MB_CASE_LOWER, $encoding);
    }

    /**
     * Converts string to uppercase using a specified character encoding.
     *
     * See: https://www.php.net/manual/en/mbstring.supported-encodings.php
     *
     * @param string $string
     * @param string $encoding
     * @return string
     */
    public static function uppercase(string $string, string $encoding = 'UTF-8'): string
    {
        return mb_convert_case($string, MB_CASE_UPPER, $encoding);
    }

    /**
     * Converts string to title case using a specified character encoding.
     *
     * @param string $string
     * @param string $encoding
     * @return string
     */
    public static function titleCase(string $string, string $encoding = 'UTF-8'): string
    {
        return mb_convert_case($string, MB_CASE_TITLE, $encoding);
    }

    /**
     * Converts string to camel case, removing any non-alpha and non-numeric characters.
     *
     * @param string $string
     * @return string
     */
    public static function camelCase(string $string): string
    {

        // Non-alpha and non-numeric characters become spaces

        $string = preg_replace('/[^a-z0-9]+/i', ' ', $string) ?? '';

        $string = ucwords(strtolower(trim($string)));

        return lcfirst(str_replace(" ", "", $string));

    }

    /**
     * Converts string to kebab case (URL-friendly slug), replacing any non-alpha
     * and non-numeric characters with a hyphen.
     *
     * @param string $string
     * @param bool $lowercase (Convert string to lowercase)
     * @return string
     */
    public static function kebabCase(string $string, bool $lowercase = false): string
    {

        $string = str_replace("'", '', self::transliterate($string));

        // Replace any run of non letter or digit characters with a single hyphen (-)
        $string = trim(preg_replace('/[^a-z0-9]+/i', '-', $string) ?? '', '-');

        if (true === $lowercase) {
            return strtolower($string);
        }

        return $string;

    }

    /**
     * Converts string to snake case, replacing any non-alpha
     * and non-numeric characters with an underscore.
     *
     * @param string $string
     * @param bool $lowercase (Convert string to lowercase)
     * @return string
     */
    public static function snakeCase(string $string, bool $lowercase = true): string
    {

        // Replace any run of non letter or digit characters with a single underscore (_)
        $string = trim(preg_replace('/[^a-z0-9]+/i', '_', self::transliterate($string)) ?? '', '_');

        if (true === $lowercase) {
            return strtolower($string);
        }

        return $string;

    }

    /**
     * Latin-1 Supplement and Latin Extended-A letters, with their ASCII equivalents.
     */
    private const TRANSLITERATIONS = [
        'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C',
        'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
        'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O',
        'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y', 'Þ' => 'TH', 'ß' => 'ss', 'à' => 'a',
        'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c', 'è' => 'e',
        'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ð' => 'd',
        'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ø' => 'o', 'ù' => 'u',
        'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'þ' => 'th', 'ÿ' => 'y', 'Ā' => 'A', 'ā' => 'a',
        'Ă' => 'A', 'ă' => 'a', 'Ą' => 'A', 'ą' => 'a', 'Ć' => 'C', 'ć' => 'c', 'Ĉ' => 'C', 'ĉ' => 'c',
        'Ċ' => 'C', 'ċ' => 'c', 'Č' => 'C', 'č' => 'c', 'Ď' => 'D', 'ď' => 'd', 'Đ' => 'D', 'đ' => 'd',
        'Ē' => 'E', 'ē' => 'e', 'Ĕ' => 'E', 'ĕ' => 'e', 'Ė' => 'E', 'ė' => 'e', 'Ę' => 'E', 'ę' => 'e',
        'Ě' => 'E', 'ě' => 'e', 'Ĝ' => 'G', 'ĝ' => 'g', 'Ğ' => 'G', 'ğ' => 'g', 'Ġ' => 'G', 'ġ' => 'g',
        'Ģ' => 'G', 'ģ' => 'g', 'Ĥ' => 'H', 'ĥ' => 'h', 'Ħ' => 'H', 'ħ' => 'h', 'Ĩ' => 'I', 'ĩ' => 'i',
        'Ī' => 'I', 'ī' => 'i', 'Ĭ' => 'I', 'ĭ' => 'i', 'Į' => 'I', 'į' => 'i', 'İ' => 'I', 'ı' => 'i',
        'Ĳ' => 'IJ', 'ĳ' => 'ij', 'Ĵ' => 'J', 'ĵ' => 'j', 'Ķ' => 'K', 'ķ' => 'k', 'ĸ' => 'k', 'Ĺ' => 'L',
        'ĺ' => 'l', 'Ļ' => 'L', 'ļ' => 'l', 'Ľ' => 'L', 'ľ' => 'l', 'Ŀ' => 'L', 'ŀ' => 'l', 'Ł' => 'L',
        'ł' => 'l', 'Ń' => 'N', 'ń' => 'n', 'Ņ' => 'N', 'ņ' => 'n', 'Ň' => 'N', 'ň' => 'n', 'ŉ' => 'n',
        'Ŋ' => 'N', 'ŋ' => 'n', 'Ō' => 'O', 'ō' => 'o', 'Ŏ' => 'O', 'ŏ' => 'o', 'Ő' => 'O', 'ő' => 'o',
        'Œ' => 'OE', 'œ' => 'oe', 'Ŕ' => 'R', 'ŕ' => 'r', 'Ŗ' => 'R', 'ŗ' => 'r', 'Ř' => 'R', 'ř' => 'r',
        'Ś' => 'S', 'ś' => 's', 'Ŝ' => 'S', 'ŝ' => 's', 'Ş' => 'S', 'ş' => 's', 'Š' => 'S', 'š' => 's',
        'Ţ' => 'T', 'ţ' => 't', 'Ť' => 'T', 'ť' => 't', 'Ŧ' => 'T', 'ŧ' => 't', 'Ũ' => 'U', 'ũ' => 'u', 'Ū' => 'U', 'ū' => 'u',
        'Ŭ' => 'U', 'ŭ' => 'u', 'Ů' => 'U', 'ů' => 'u', 'Ű' => 'U', 'ű' => 'u', 'Ų' => 'U', 'ų' => 'u',
        'Ŵ' => 'W', 'ŵ' => 'w', 'Ŷ' => 'Y', 'ŷ' => 'y', 'Ÿ' => 'Y', 'Ź' => 'Z', 'ź' => 'z', 'Ż' => 'Z',
        'ż' => 'z', 'Ž' => 'Z', 'ž' => 'z', 'ſ' => 's'
    ];

    /**
     * Replace accented Latin letters with their ASCII equivalents.
     * All other characters are left unchanged.
     *
     * @param string $string
     * @return string
     */
    private static function transliterate(string $string): string
    {
        return strtr($string, self::TRANSLITERATIONS);
    }

    private const CHARS_ALPHA_LOWER = 'abcdefghijklmnopqrstuvwxyz';
    private const CHARS_ALPHA_UPPER = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const CHARS_NUMERIC = '0123456789';
    private const CHARS_NONZERO = '123456789';

    /*
     * Backticks and quotation marks are omitted.
     * This does not make the string safe to use in SQL, HTML or a shell command without escaping.
     */
    private const CHARS_SYMBOL = '-=/\\[];,.~!@#$%^&*()_+{}|:?<>';

    public const RANDOM_TYPE_NONZERO = 'nonzero';
    public const RANDOM_TYPE_NUMERIC = 'numeric';
    public const RANDOM_TYPE_ALPHA = 'alpha';
    public const RANDOM_TYPE_ALPHA_LOWER = 'alpha_lower';
    public const RANDOM_TYPE_ALPHA_UPPER = 'alpha_upper';
    public const RANDOM_TYPE_ALPHANUMERIC = 'alphanumeric';
    public const RANDOM_TYPE_ALPHANUMERIC_LOWER = 'alphanumeric_lower';
    public const RANDOM_TYPE_ALPHANUMERIC_UPPER = 'alphanumeric_upper';
    public const RANDOM_TYPE_ALL = 'all';

    /**
     * Return a random string of specified length and type.
     *
     * Note: Returned string is not cryptographically secure.
     *
     * @param int $length
     * @param string $type (Any RANDOM_TYPE_* constant)
     * @return string
     */
    public static function random(int $length = 8, string $type = self::RANDOM_TYPE_ALL): string
    {

        $chars = match ($type) {
            self::RANDOM_TYPE_NONZERO => self::CHARS_NONZERO,
            self::RANDOM_TYPE_NUMERIC => self::CHARS_NUMERIC,
            self::RANDOM_TYPE_ALPHA => self::CHARS_ALPHA_LOWER . self::CHARS_ALPHA_UPPER,
            self::RANDOM_TYPE_ALPHA_LOWER => self::CHARS_ALPHA_LOWER,
            self::RANDOM_TYPE_ALPHA_UPPER => self::CHARS_ALPHA_UPPER,
            self::RANDOM_TYPE_ALPHANUMERIC => self::CHARS_ALPHA_LOWER . self::CHARS_ALPHA_UPPER . self::CHARS_NUMERIC,
            self::RANDOM_TYPE_ALPHANUMERIC_LOWER => self::CHARS_ALPHA_LOWER . self::CHARS_NUMERIC,
            self::RANDOM_TYPE_ALPHANUMERIC_UPPER => self::CHARS_ALPHA_UPPER . self::CHARS_NUMERIC,
            default => self::CHARS_ALPHA_LOWER . self::CHARS_ALPHA_UPPER . self::CHARS_NUMERIC . self::CHARS_SYMBOL, // All
        };

        // Numeric types use random_int, as they always have
        $numeric = $type === self::RANDOM_TYPE_NUMERIC || $type === self::RANDOM_TYPE_NONZERO;

        $max = strlen($chars) - 1;
        $result = '';

        for ($i = 0; $i < $length; $i++) {
            $result .= $chars[$numeric ? random_int(0, $max) : mt_rand(0, $max)];
        }

        return $result;

    }

    /**
     * Return a cryptographically secure unique identifier (UID) comprised of lowercase letters and numbers.
     *
     * @param int $length
     * @return string
     * @throws ValueError
     */
    public static function uid(int $length = 8): string
    {

        if ($length < 1) {
            // Same exception random_bytes() has always thrown for this length
            throw new ValueError('random_bytes(): Argument #1 ($length) must be greater than 0');
        }

        // Rounds up without overflowing when $length is PHP_INT_MAX
        return substr(bin2hex(random_bytes(intdiv($length - 1, 2) + 1)), 0, $length);

    }

    /**
     * Return a UUID v4 string.
     *
     * @return string
     */
    public static function uuid4(): string
    {

        $data = random_bytes(16);

        $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // Set version to 0100
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Set bits 6-7 to 10

        $hex = bin2hex($data);

        return substr($hex, 0, 8) . '-' .
            substr($hex, 8, 4) . '-' .
            substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' .
            substr($hex, 20, 12);

    }

    /**
     * Return a lexicographically sortable UUID v7 string.
     *
     * @return string
     */
    public static function uuid7(): string
    {

        static $last_timestamp = 0;
        static $sequence = 0;

        $timestamp = (int)(microtime(true) * 1000);

        if ($timestamp > $last_timestamp) {

            $last_timestamp = $timestamp;

            /*
             * RFC 9562 recommends a randomized starting sequence.
             * Starting in the lower half leaves room for at least 2048 UUIDs per millisecond.
             */
            $sequence = random_int(0, 0x07ff);

        } else { // Same millisecond, or the clock moved backwards

            $sequence++;

            if ($sequence > 0x0fff) {

                if ($timestamp < $last_timestamp) {

                    // The clock moved backwards: advance the timestamp instead of waiting for the clock to catch up
                    $last_timestamp++;

                } else {

                    // Wait until the next millisecond

                    do {
                        $timestamp = (int)(microtime(true) * 1000);
                    } while ($timestamp <= $last_timestamp);

                    $last_timestamp = $timestamp;

                }

                $sequence = random_int(0, 0x07ff);

            }

        }

        $random = random_bytes(8);

        // Set RFC 9562 variant bits (10xxxxxx)
        $random[0] = chr((ord($random[0]) & 0x3f) | 0x80);

        $hex =
            sprintf('%012x', $last_timestamp) .
            sprintf('%04x', 0x7000 | $sequence) .
            bin2hex($random);

        return substr($hex, 0, 8) . '-' .
            substr($hex, 8, 4) . '-' .
            substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' .
            substr($hex, 20, 12);

    }

    /**
     * Is string a valid UUID (versions 1-8)?
     *
     * @param string $uuid
     * @return bool
     */
    public static function isValidUuid(string $uuid): bool
    {
        return preg_match(
                '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i',
                $uuid) === 1;
    }

    /**
     * Convert 16 byte binary string to UUID.
     *
     * @param string $binary
     * @return string
     */
    public static function binToUuid(string $binary): string
    {

        $hex = bin2hex($binary);

        return substr($hex, 0, 8) . '-' .
            substr($hex, 8, 4) . '-' .
            substr($hex, 12, 4) . '-' .
            substr($hex, 16, 4) . '-' .
            substr($hex, 20, 12);

    }

    /**
     * Convert UUID to 16 byte binary string.
     *
     * Returns an empty string (and PHP emits a warning) if the UUID is not hexadecimal.
     *
     * @param string $uuid
     * @return string
     */
    public static function uuidToBin(string $uuid): string
    {
        $binary = hex2bin(str_replace('-', '', $uuid));
        return $binary === false ? '' : $binary;
    }

    /**
     * Verify input string has a specified complexity.
     *
     * Lengths and special characters are counted in characters for valid UTF-8 strings, otherwise in bytes.
     *
     * @param string $string
     * @param int $min_length
     * @param int $max_length (0 for no max)
     * @param int $lowercase (Minimum number of lowercase characters)
     * @param int $uppercase (Minimum number of uppercase characters)
     * @param int $digits (Minimum number of digits)
     * @param int $special_chars (Minimum number of non-alphabetic and non-numeric characters)
     * @return bool
     */
    public static function hasComplexity(string $string, int $min_length, int $max_length, int $lowercase, int $uppercase, int $digits, int $special_chars): bool
    {

        $utf8 = mb_check_encoding($string, 'UTF-8');
        $length = $utf8 ? mb_strlen($string, 'UTF-8') : strlen($string);

        if ($length < $min_length) {
            return false;
        }

        if ($max_length > 0 && $length > $max_length) {
            return false;
        }

        if ($lowercase > 0 && preg_match_all('/[a-z]/', $string) < $lowercase) {
            return false;
        }

        if ($uppercase > 0 && preg_match_all('/[A-Z]/', $string) < $uppercase) {
            return false;
        }

        if ($digits > 0 && preg_match_all('/[0-9]/', $string) < $digits) {
            return false;
        }

        if ($special_chars > 0 && preg_match_all($utf8 ? '/[^A-Za-z0-9]/u' : '/[^A-Za-z0-9]/', $string) < $special_chars) {
            return false;
        }

        return true;

    }

    /*
     * |--------------------------------------------------------------------------
     * | Deprecated
     * |--------------------------------------------------------------------------
     */

    /**
     * Checks if string contains a case-sensitive needle.
     *
     * This method has been deprecated in favor of PHP native function str_contains.
     *
     * @param string $string
     * @param string $needle
     * @return bool
     * @deprecated
     */
    public static function has(string $string, string $needle): bool
    {
        return str_contains($string, $needle);
    }

    /**
     * Checks if string contains a space character (" ").
     *
     * This method has been deprecated in favor of PHP native function str_contains.
     *
     * @param string $string
     * @return bool
     * @deprecated
     */
    public static function hasSpace(string $string): bool
    {
        return str_contains($string, ' ');
    }

    /**
     * Checks if a string starts with a given case-sensitive string.
     *
     * This method has been deprecated in favor of PHP native function str_starts_with.
     *
     * @param string $string
     * @param string $starts_with
     * @return bool
     * @deprecated
     */
    public static function startsWith(string $string, string $starts_with = ''): bool
    {
        return str_starts_with($string, $starts_with);
    }

    /**
     * Checks if a string ends with a given case-sensitive string.
     *
     * This method has been deprecated in favor of PHP native function str_ends_with.
     *
     * @param string $string
     * @param string $ends_with
     * @return bool
     * @deprecated
     */
    public static function endsWith(string $string, string $ends_with = ''): bool
    {
        return str_ends_with($string, $ends_with);
    }

    /**
     * Return a UUID v4 string.
     *
     * This method has been deprecated in favor of Str::uuid4 and Str::uuid7.
     *
     * @return string
     * @deprecated
     */
    public static function uuid(): string
    {
        return self::uuid4();
    }

}