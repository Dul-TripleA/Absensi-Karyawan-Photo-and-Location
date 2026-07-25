<?php

if (!function_exists('isHolidayAttendance')) {

    function isHolidayAttendance($date)
    {
        $date = \Carbon\Carbon::parse($date);

        // Minggu selalu libur
        if ($date->isSunday()) {
            return true;
        }

        // Sabtu
        if ($date->isSaturday()) {

            // Hitung Sabtu ke berapa dalam bulan
            $week = 0;

            for ($day = 1; $day <= $date->day; $day++) {

                $d = \Carbon\Carbon::create(
                    $date->year,
                    $date->month,
                    $day
                );

                if ($d->isSaturday()) {
                    $week++;
                }
            }

            // Sabtu ke-2 dan ke-4 libur
            return in_array($week, [2, 4]);
        }

        return false;
    }
}