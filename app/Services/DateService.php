<?php

namespace App\Services;

use DateTime;
use DateTimeZone;
use IntlDateFormatter;

class DateService
{
    public function formattedDate(string $format)
    {
        $formatter = new IntlDateFormatter(
            'id_ID',
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            'Asia/Jakarta',
            IntlDateFormatter::GREGORIAN,
            $format
        );

        return $formatter;
    }

    public function getFormattedDate()
    {
        $formattedDate = $this->formattedDate('d MMMM yyy')->format(new DateTime('now'));

        return $formattedDate;
    }

    public function getFormattedTime()
    {
        $start_time = $this->formattedDate('HH.mm')->format(now());

        $end_time = $this->formattedDate('HH.mm')->format(now());

        return $start_time . ' - ' . $end_time . ' WIB';
    }

    public function getFormattedDateAndTime()
    {
        $formattedDate = $this->formattedDate('d MMMM yyy')->format(new DateTime('now'));

        $end_time = $this->formattedDate('HH.mm')->format(now());

        return $formattedDate . ' ' . $end_time . ' WIB';
    }

    public function getFormattedBirthdate(int $birthdate)
    {
        $unix_timestamp = ($birthdate - 25569) * 86400;
        $birthdate = $this->formattedDate('d MMMM yyyy')->format($unix_timestamp);

        return $birthdate;
    }

    public function getFormattedDates($date)
    {
        $formattedDate = $this->formattedDate('d MMMM yyy')->format(
            new DateTime($date, new DateTimeZone('Asia/Jakarta'))
        );

        return $formattedDate;
    }

    public function getFormattedTimes($start_time, $end_time)
    {
        $start_time = $this->formattedDate('HH.mm')->format(
            new DateTime($start_time, new DateTimeZone('Asia/Jakarta'))
        );

        $end_time = $this->formattedDate('HH.mm')->format(new DateTime($end_time, new DateTimeZone('Asia/Jakarta')));

        return $start_time . ' - ' . $end_time . ' WIB';
    }
}
