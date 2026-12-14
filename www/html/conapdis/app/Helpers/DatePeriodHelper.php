<?php

namespace App\Helpers;

use Carbon\Carbon;
use DateTimeInterface;

/**
 * Utilities to determine semester and trimester for a given date.
 *
 * Usage examples:
 * DatePeriodHelper::semesterOf('2025-02-15'); // 1
 * DatePeriodHelper::trimesterRange(now());
 */
class DatePeriodHelper
{
    /**
     * Return the semester number (1 or 2) for the given date.
     *
     * @param string|DateTimeInterface|null $date
     * @return int
     */
    public static function semesterOf($date = null): int
    {
        $dt = self::toCarbon($date);
        $month = (int) $dt->format('n');

        return ($month <= 6) ? 1 : 2;
    }

    /**
     * Return an array with keys: number, start (Carbon), end (Carbon).
     *
     * @param string|DateTimeInterface|null $date
     * @return array
     */
    public static function semesterRange($date = null): array
    {
        $dt = self::toCarbon($date);
        $year = (int) $dt->format('Y');
        $sem = self::semesterOf($dt);

        if ($sem === 1) {
            $start = Carbon::create($year, 1, 1, 0, 0, 0);
            $end = Carbon::create($year, 6, 30, 23, 59, 59);
        } else {
            $start = Carbon::create($year, 7, 1, 0, 0, 0);
            $end = Carbon::create($year, 12, 31, 23, 59, 59);
        }

        return [
            'number' => $sem,
            'start' => $start,
            'end' => $end,
        ];
    }

    /**
     * Return the trimester number (1..4) for the given date.
     *
     * @param string|DateTimeInterface|null $date
     * @return int
     */
    public static function trimesterOf($date = null): int
    {
        $dt = self::toCarbon($date);
        $month = (int) $dt->format('n');

        return (int) ceil($month / 3);
    }

    /**
     * Return an array with keys: number, start (Carbon), end (Carbon).
     *
     * @param string|DateTimeInterface|null $date
     * @return array
     */
    public static function trimesterRange($date = null): array
    {
        $dt = self::toCarbon($date);
        $year = (int) $dt->format('Y');
        $tri = self::trimesterOf($dt);

        $startMonth = ($tri - 1) * 3 + 1;
        $endMonth = $startMonth + 2;

        $start = Carbon::create($year, $startMonth, 1, 0, 0, 0);
        $end = Carbon::create($year, $endMonth, 1, 0, 0, 0)->endOfMonth()->setTime(23, 59, 59);

        return [
            'number' => $tri,
            'start' => $start,
            'end' => $end,
        ];
    }

    /**
     * Normalize input into a Carbon instance.
     *
     * @param string|DateTimeInterface|null $date
     * @return Carbon
     */
    protected static function toCarbon($date = null): Carbon
    {
        if ($date instanceof Carbon) {
            return $date->copy();
        }

        if ($date instanceof DateTimeInterface) {
            return Carbon::instance($date);
        }

        if (is_null($date)) {
            return Carbon::now();
        }

        return Carbon::parse($date);
    }
}
