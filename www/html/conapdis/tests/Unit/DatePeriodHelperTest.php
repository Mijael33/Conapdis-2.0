<?php

namespace Tests\Unit;

use App\Helpers\DatePeriodHelper;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class DatePeriodHelperTest extends TestCase
{
    public function test_semester_of_dates()
    {
        $this->assertEquals(1, DatePeriodHelper::semesterOf('2025-01-01'));
        $this->assertEquals(1, DatePeriodHelper::semesterOf('2025-06-30'));
        $this->assertEquals(2, DatePeriodHelper::semesterOf('2025-07-01'));
        $this->assertEquals(2, DatePeriodHelper::semesterOf('2025-12-31'));
    }

    public function test_semester_range()
    {
        $r = DatePeriodHelper::semesterRange('2025-02-15');
        $this->assertEquals(1, $r['number']);
        $this->assertInstanceOf(Carbon::class, $r['start']);
        $this->assertInstanceOf(Carbon::class, $r['end']);
        $this->assertEquals('2025-01-01 00:00:00', $r['start']->format('Y-m-d H:i:s'));
        $this->assertEquals('2025-06-30 23:59:59', $r['end']->format('Y-m-d H:i:s'));

        $r2 = DatePeriodHelper::semesterRange('2025-10-10');
        $this->assertEquals(2, $r2['number']);
        $this->assertEquals('2025-07-01 00:00:00', $r2['start']->format('Y-m-d H:i:s'));
        $this->assertEquals('2025-12-31 23:59:59', $r2['end']->format('Y-m-d H:i:s'));
    }

    public function test_trimester_of_dates()
    {
        $this->assertEquals(1, DatePeriodHelper::trimesterOf('2025-01-15'));
        $this->assertEquals(2, DatePeriodHelper::trimesterOf('2025-04-01'));
        $this->assertEquals(3, DatePeriodHelper::trimesterOf('2025-08-31'));
        $this->assertEquals(4, DatePeriodHelper::trimesterOf('2025-12-01'));
    }

    public function test_trimester_range()
    {
        $r = DatePeriodHelper::trimesterRange('2025-02-10');
        $this->assertEquals(1, $r['number']);
        $this->assertEquals('2025-01-01 00:00:00', $r['start']->format('Y-m-d H:i:s'));
        $this->assertEquals('2025-03-31 23:59:59', $r['end']->format('Y-m-d H:i:s'));

        $r2 = DatePeriodHelper::trimesterRange('2025-11-05');
        $this->assertEquals(4, $r2['number']);
        $this->assertEquals('2025-10-01 00:00:00', $r2['start']->format('Y-m-d H:i:s'));
        $this->assertEquals('2025-12-31 23:59:59', $r2['end']->format('Y-m-d H:i:s'));
    }
}
