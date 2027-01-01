<?php

/**
 * Normalizes optional start/end search date inputs for PostCalendar search.
 *
 * @package   OpenEMR
 * @link      https://www.open-emr.org
 * @author    Simon Quigley <squigley@altispeed.com>
 * @copyright Copyright (c) 2027 Altispeed Technologies <https://www.altispeed.com>
 * @license   https://github.com/openemr/openemr/blob/master/LICENSE GNU General Public License 3
 */

declare(strict_types=1);

namespace OpenEMR\Common\Calendar;

final class PostCalendarSearchDateHelper
{
    /**
     * Normalize an m/d/Y search date input, returning null when blank or malformed.
     */
    public static function normalizeDateInput(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        $parts = explode('/', $trimmed);
        if (count($parts) !== 3) {
            return null;
        }

        [$month, $day, $year] = $parts;
        if (!ctype_digit($month) || !ctype_digit($day) || !ctype_digit($year) || strlen($year) !== 4) {
            return null;
        }

        $monthInt = (int) $month;
        $dayInt = (int) $day;
        $yearInt = (int) $year;
        if (!checkdate($monthInt, $dayInt, $yearInt)) {
            return null;
        }

        return sprintf('%02d/%02d/%04d', $monthInt, $dayInt, $yearInt);
    }

    /**
     * Apply optional start/end dates to PostCalendar pcGetEvents() arguments.
     *
     * Omits start/end when either date is blank or invalid so pcGetEvents()
     * falls back to its default date range instead of splitting "//".
     *
     * @param array<string, mixed> $searchArgs
     * @return array<string, mixed>
     */
    public static function applyDateRangeArgs(array $searchArgs, mixed $start, mixed $end): array
    {
        $normalizedStart = self::normalizeDateInput($start);
        $normalizedEnd = self::normalizeDateInput($end);

        if ($normalizedStart !== null && $normalizedEnd !== null) {
            $searchArgs['start'] = $normalizedStart;
            $searchArgs['end'] = $normalizedEnd;
        }

        return $searchArgs;
    }
}
