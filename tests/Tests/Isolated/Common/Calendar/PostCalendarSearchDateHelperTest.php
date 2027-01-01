<?php

/**
 * Isolated tests for PostCalendarSearchDateHelper.
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    Simon Quigley <squigley@altispeed.com>
 * @copyright Copyright (c) 2027 Altispeed Technologies <https://www.altispeed.com>
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Tests\Isolated\Common\Calendar;

use OpenEMR\Common\Calendar\PostCalendarSearchDateHelper;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PostCalendarSearchDateHelperTest extends TestCase
{
    /**
     * @codeCoverageIgnore Data providers run before coverage instrumentation starts.
     *
     * @return iterable<string, array{mixed, ?string}>
     */
    public static function dateInputProvider(): iterable
    {
        yield 'valid date' => ['01/15/2027', '01/15/2027'];
        yield 'valid single-digit date with whitespace is zero-padded' => [' 1/5/2027 ', '01/05/2027'];
        yield 'two-digit year rejected' => ['01/15/27', null];
        yield 'five-digit year rejected' => ['01/15/10000', null];
        yield 'empty string' => ['', null];
        yield 'whitespace only' => ['   ', null];
        yield 'null' => [null, null];
        yield 'legacy slash placeholder' => ['//', null];
        yield 'invalid calendar date' => ['02/30/2027', null];
        yield 'non-string array' => [['01/15/2027'], null];
        yield 'missing year' => ['01/15', null];
    }

    #[DataProvider('dateInputProvider')]
    public function testNormalizeDateInput(mixed $input, ?string $expected): void
    {
        $this->assertSame($expected, PostCalendarSearchDateHelper::normalizeDateInput($input));
    }

    public function testApplyDateRangeArgsSetsBothWhenValid(): void
    {
        $result = PostCalendarSearchDateHelper::applyDateRangeArgs(
            ['s_keywords' => 'test'],
            '01/01/2027',
            '01/31/2027'
        );

        $this->assertSame([
            's_keywords' => 'test',
            'start' => '01/01/2027',
            'end' => '01/31/2027',
        ], $result);
    }

    public function testApplyDateRangeArgsOmitsDatesWhenEitherIsBlank(): void
    {
        $base = ['s_keywords' => 'test'];

        $this->assertSame($base, PostCalendarSearchDateHelper::applyDateRangeArgs($base, '', ''));
        $this->assertSame($base, PostCalendarSearchDateHelper::applyDateRangeArgs($base, '', '01/31/2027'));
        $this->assertSame($base, PostCalendarSearchDateHelper::applyDateRangeArgs($base, '01/01/2027', ''));
        $this->assertSame($base, PostCalendarSearchDateHelper::applyDateRangeArgs($base, '//', '//'));
    }
}
