<?php

namespace App\Services;

use DateTime;
use IntlDateFormatter;

class DateService
{
    public function getScheduledDate($test)
    {
        $start_date = $test->start_date;
        $start_date_parts = explode(' ', $start_date);

        $start_day = $start_date_parts[0];
        $start_month = $start_date_parts[1];
        $start_year = $start_date_parts[2];

        return $start_day . ' ' . $start_month . ' ' . $start_year;
    }

    public function getScheduledTime($test)
    {
        $start_date = $test->start_date;
        $start_date_parts = explode(' ', $start_date);

        $end_date = $test->end_date;

        $end_date_parts = explode(' ', $end_date);
        $end_date_parts = explode(' ', $end_date);

        $start_time = array_pop($start_date_parts);
        $end_time = array_pop($end_date_parts);

        [$start_hour, $start_minute] = explode(':', $start_time);
        [$end_hour, $end_minute] = explode(':', $end_time);

        return $start_hour .
            '.' .
            $start_minute .
            ' - ' .
            $end_hour .
            '.' .
            $end_minute;
    }

    public function getFormattedDate()
    {
        $locale = 'id_ID';
        $timezone = 'Asia/Bangkok';

        // Create an IntlDateFormatter object for the desired format and locale
        $formatter = new IntlDateFormatter(
            $locale,
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            $timezone,
            IntlDateFormatter::GREGORIAN,
            'd MMMM yyyy HH:mm'
        );

        $formattedDate = $formatter->format(new DateTime('now'));

        return $formattedDate;
    }
}
