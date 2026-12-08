<?php

namespace Bayfront\StringHelpers\Tests;

use Bayfront\StringHelpers\Str;
use PHPUnit\Framework\TestCase;
use ValueError;

class StrTest extends TestCase
{

    /*
     * |--------------------------------------------------------------------------
     * | startWith / endWith
     * |--------------------------------------------------------------------------
     */

    public function testStartWithAddsMissingPrefix(): void
    {
        $this->assertSame('Hello! string', Str::startWith('string', 'Hello! '));
    }

    public function testStartWithKeepsExistingPrefix(): void
    {
        $this->assertSame('Hello! string', Str::startWith('Hello! string', 'Hello! '));
        $this->assertSame('string', Str::startWith('string'));
    }

    public function testEndWithAddsMissingSuffix(): void
    {
        $this->assertSame('string Goodbye!', Str::endWith('string', ' Goodbye!'));
    }

    public function testEndWithKeepsExistingSuffix(): void
    {
        $this->assertSame('string Goodbye!', Str::endWith('string Goodbye!', ' Goodbye!'));
        $this->assertSame('string', Str::endWith('string'));
    }

    /*
     * |--------------------------------------------------------------------------
     * | Case conversion
     * |--------------------------------------------------------------------------
     */

    public function testLowercase(): void
    {
        $this->assertSame('this is ünïcode.', Str::lowercase('THIS is ÜNÏCODE.'));
    }

    public function testUppercase(): void
    {
        $this->assertSame('THIS IS ÜNÏCODE.', Str::uppercase('this is ünïcode.'));
    }

    public function testTitleCase(): void
    {
        $this->assertSame('This Is Ünïcode.', Str::titleCase('this is ünïcode.'));
    }

    public function testCaseConversionThrowsOnInvalidEncoding(): void
    {
        $this->expectException(ValueError::class);
        $this->assertSame('string', Str::lowercase('string', 'NOT-AN-ENCODING'));
    }

    public function testCamelCase(): void
    {
        $this->assertSame('thisIsAString', Str::camelCase('This is a string.'));
        $this->assertSame('helloWorldFooBar9x', Str::camelCase('hello WORLD-foo_bar 9x'));
        $this->assertSame('', Str::camelCase(''));
    }

    public function testKebabCase(): void
    {
        $this->assertSame('This-is-a-string', Str::kebabCase('This is a string.'));
        $this->assertSame('this-is-a-string', Str::kebabCase('  This -- is a string!  ', true));
        $this->assertSame('', Str::kebabCase('!!!'));
    }

    public function testKebabCaseRemovesApostrophes(): void
    {
        $this->assertSame('Dont-stop', Str::kebabCase("Don't stop"));
    }

    public function testKebabCaseTransliteratesAccentedLetters(): void
    {
        $this->assertSame('cafe-creme-brulee', Str::kebabCase('Café crème brûlée', true));
        $this->assertSame('Strasse-AEsir-Lodz', Str::kebabCase('Straße Æsir Łódź'));
    }

    public function testKebabCaseReplacesOtherCharacters(): void
    {
        $this->assertSame('a-b', Str::kebabCase('a ☃ b'));
        $this->assertSame('ab-cd', Str::kebabCase("ab\xffcd")); // Invalid UTF-8
    }

    public function testSnakeCase(): void
    {
        $this->assertSame('this_is_a_string', Str::snakeCase('This is a string.'));
        $this->assertSame('This_is_a_string', Str::snakeCase('This -- is a string!', false));
        $this->assertSame('don_t_stop', Str::snakeCase("Don't stop"));
    }

    public function testSnakeCaseTransliteratesAccentedLetters(): void
    {
        $this->assertSame('uber_strasse', Str::snakeCase('Über Straße'));
    }

    /*
     * |--------------------------------------------------------------------------
     * | random / uid
     * |--------------------------------------------------------------------------
     */

    /**
     * @return array<string, array{string, string}>
     */
    public static function randomTypeProvider(): array
    {
        return [
            'nonzero' => [Str::RANDOM_TYPE_NONZERO, '/^[1-9]+$/'],
            'numeric' => [Str::RANDOM_TYPE_NUMERIC, '/^[0-9]+$/'],
            'alpha' => [Str::RANDOM_TYPE_ALPHA, '/^[a-zA-Z]+$/'],
            'alpha_lower' => [Str::RANDOM_TYPE_ALPHA_LOWER, '/^[a-z]+$/'],
            'alpha_upper' => [Str::RANDOM_TYPE_ALPHA_UPPER, '/^[A-Z]+$/'],
            'alphanumeric' => [Str::RANDOM_TYPE_ALPHANUMERIC, '/^[a-zA-Z0-9]+$/'],
            'alphanumeric_lower' => [Str::RANDOM_TYPE_ALPHANUMERIC_LOWER, '/^[a-z0-9]+$/'],
            'alphanumeric_upper' => [Str::RANDOM_TYPE_ALPHANUMERIC_UPPER, '/^[A-Z0-9]+$/'],
            'all' => [Str::RANDOM_TYPE_ALL, '/^[a-zA-Z0-9\-=\/\\\\\[\];,.~!@#$%^&*()_+{}|:?<>]+$/'],
            'unknown' => ['unknown', '/^[a-zA-Z0-9\-=\/\\\\\[\];,.~!@#$%^&*()_+{}|:?<>]+$/'],
        ];
    }

    /**
     * @dataProvider randomTypeProvider
     */
    public function testRandomReturnsLengthAndCharacters(string $type, string $pattern): void
    {
        $string = Str::random(64, $type);

        $this->assertSame(64, strlen($string));
        $this->assertMatchesRegularExpression($pattern, $string);
    }

    public function testRandomDefaultLength(): void
    {
        $this->assertSame(8, strlen(Str::random()));
    }

    public function testRandomNonPositiveLengthReturnsEmptyString(): void
    {
        $this->assertSame('', Str::random(0));
        $this->assertSame('', Str::random(-1, Str::RANDOM_TYPE_NUMERIC));
    }

    public function testRandomAllExcludesQuotesAndBackticks(): void
    {
        $this->assertDoesNotMatchRegularExpression('/[\'"`]/', Str::random(1000));
    }

    public function testUid(): void
    {
        $this->assertMatchesRegularExpression('/^[a-f0-9]{8}$/', Str::uid());
        $this->assertSame(1, strlen(Str::uid(1)));
        $this->assertSame(15, strlen(Str::uid(15)));
        $this->assertSame(16, strlen(Str::uid(16)));
    }

    public function testUidThrowsOnZeroLength(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessage('random_bytes(): Argument #1 ($length) must be greater than 0');
        Str::uid(0);
    }

    public function testUidThrowsOnNegativeLength(): void
    {
        $this->expectException(ValueError::class);
        $this->expectExceptionMessage('random_bytes(): Argument #1 ($length) must be greater than 0');
        Str::uid(-3);
    }

    /*
     * |--------------------------------------------------------------------------
     * | UUID
     * |--------------------------------------------------------------------------
     */

    public function testUuid4(): void
    {
        $uuid = Str::uuid4();

        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $uuid);
        $this->assertTrue(Str::isValidUuid($uuid));
        $this->assertNotSame($uuid, Str::uuid4());
    }

    public function testUuid7(): void
    {
        $uuid = Str::uuid7();

        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-7[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $uuid);
        $this->assertTrue(Str::isValidUuid($uuid));
    }

    public function testUuid7ContainsCurrentTimestamp(): void
    {
        $before = (int)(microtime(true) * 1000);
        $uuid = Str::uuid7();
        $after = (int)(microtime(true) * 1000);

        $timestamp = (int)hexdec(substr(str_replace('-', '', $uuid), 0, 12));

        $this->assertGreaterThanOrEqual($before, $timestamp);
        $this->assertLessThanOrEqual($after + 1, $timestamp);
    }

    public function testUuid7IsMonotonic(): void
    {
        $previous = Str::uuid7();

        for ($i = 0; $i < 20000; $i++) {
            $uuid = Str::uuid7();
            $this->assertGreaterThan($previous, $uuid);
            $previous = $uuid;
        }
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function uuidProvider(): array
    {
        return [
            'v1' => ['c232ab00-9414-11ec-b3c8-9f6bdeced846', true],
            'v4' => ['9b77a49f-5d5a-4699-a8e0-21d010fdd9bc', true],
            'v4 uppercase' => ['9B77A49F-5D5A-4699-A8E0-21D010FDD9BC', true],
            'v6' => ['1ef21d2f-1207-6660-8c4f-419efbd44d48', true],
            'v7' => ['017f22e2-79b0-7cc3-98c4-dc0c0c07398f', true],
            'v8' => ['2489e9ad-2ee2-8e00-8ec9-32d5f69181c0', true],
            'v0' => ['9b77a49f-5d5a-0699-a8e0-21d010fdd9bc', false],
            'v9' => ['9b77a49f-5d5a-9699-a8e0-21d010fdd9bc', false],
            'bad variant' => ['9b77a49f-5d5a-4699-c8e0-21d010fdd9bc', false],
            'no hyphens' => ['9b77a49f5d5a4699a8e021d010fdd9bc', false],
            'trailing newline' => ["9b77a49f-5d5a-4699-a8e0-21d010fdd9bc\n", false],
            'not hex' => ['9b77a49f-5d5a-4699-a8e0-21d010fdd9bz', false],
            'empty' => ['', false],
        ];
    }

    /**
     * @dataProvider uuidProvider
     */
    public function testIsValidUuid(string $uuid, bool $valid): void
    {
        $this->assertSame($valid, Str::isValidUuid($uuid));
    }

    public function testUuidBinaryRoundTrip(): void
    {
        $uuid = Str::uuid7();
        $binary = Str::uuidToBin($uuid);

        $this->assertSame(16, strlen($binary));
        $this->assertSame($uuid, Str::binToUuid($binary));
    }

    public function testUuidToBinReturnsEmptyStringForInvalidHex(): void
    {
        $this->assertSame('', @Str::uuidToBin('not-a-uuid'));
    }

    /*
     * |--------------------------------------------------------------------------
     * | hasComplexity
     * |--------------------------------------------------------------------------
     */

    public function testHasComplexity(): void
    {
        $this->assertTrue(Str::hasComplexity('Abc123!@', 8, 32, 1, 1, 1, 1));
        $this->assertTrue(Str::hasComplexity('abc', 0, 0, 0, 0, 0, 0));
    }

    public function testHasComplexityFailures(): void
    {
        $this->assertFalse(Str::hasComplexity('Abc1!', 8, 0, 0, 0, 0, 0)); // Too short
        $this->assertFalse(Str::hasComplexity('Abc123!@', 0, 4, 0, 0, 0, 0)); // Too long
        $this->assertFalse(Str::hasComplexity('ABC123!@', 0, 0, 1, 0, 0, 0)); // Lowercase
        $this->assertFalse(Str::hasComplexity('abc123!@', 0, 0, 0, 1, 0, 0)); // Uppercase
        $this->assertFalse(Str::hasComplexity('Abcdef!@', 0, 0, 0, 0, 1, 0)); // Digits
        $this->assertFalse(Str::hasComplexity('Abc12345', 0, 0, 0, 0, 0, 1)); // Special characters
        $this->assertFalse(Str::hasComplexity('Abc12!', 0, 0, 3, 0, 0, 0)); // Minimum counts
    }

    public function testHasComplexityCountsCharactersNotBytes(): void
    {
        $this->assertFalse(Str::hasComplexity('😀😀😀😀', 8, 0, 0, 0, 0, 0));
        $this->assertTrue(Str::hasComplexity('😀😀😀😀', 4, 4, 0, 0, 0, 4));
        $this->assertFalse(Str::hasComplexity('é', 0, 0, 0, 0, 0, 2));
    }

    public function testHasComplexityCountsBytesForInvalidUtf8(): void
    {
        $this->assertTrue(Str::hasComplexity("ab\xff\xfe", 4, 4, 2, 0, 0, 2));
    }

    /*
     * |--------------------------------------------------------------------------
     * | Deprecated
     * |--------------------------------------------------------------------------
     */

    public function testHas(): void
    {
        $this->assertTrue(Str::has('This is a string.', 'is a'));
        $this->assertFalse(Str::has('This is a string.', 'this'));
    }

    public function testHasSpace(): void
    {
        $this->assertTrue(Str::hasSpace('a b'));
        $this->assertFalse(Str::hasSpace('ab'));
        $this->assertFalse(Str::hasSpace("a\tb"));
    }

    public function testStartsWith(): void
    {
        $this->assertTrue(Str::startsWith('This is a string.', 'This'));
        $this->assertTrue(Str::startsWith('This is a string.'));
        $this->assertFalse(Str::startsWith('This is a string.', 'this'));
    }

    public function testEndsWith(): void
    {
        $this->assertTrue(Str::endsWith('This is a string.', 'string.'));
        $this->assertTrue(Str::endsWith('This is a string.'));
        $this->assertFalse(Str::endsWith('This is a string.', 'String.'));
        $this->assertFalse(Str::endsWith('a', 'ba'));
    }

    public function testUuid(): void
    {
        $this->assertMatchesRegularExpression('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', Str::uuid());
    }

}
