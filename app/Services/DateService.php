<?php

namespace App\Services;

use DateTime;
use DateTimeZone;
use Illuminate\Support\Facades\Session;
use IntlDateFormatter;

class DateService
{
    public function formattedDate(string $format): IntlDateFormatter
    {
        $formatter = new IntlDateFormatter(
            Session::get('locale') === 'en' ? 'en_US' : 'id_ID',
            IntlDateFormatter::FULL,
            IntlDateFormatter::FULL,
            'Asia/Jakarta',
            IntlDateFormatter::GREGORIAN,
            $format
        );

        return $formatter;
    }

    public function getFormattedBirthdate(int $birthdate)
    {
        $unix_timestamp = ($birthdate - 25569) * 86400;
        $birthdate = $this->formattedDate('d MMMM yyyy')->format($unix_timestamp);

        return $birthdate;
    }

    public function getFormattedDates($date, $format = 'd MMMM yyy')
    {
        $formattedDate = $this->formattedDate($format)->format(new DateTime($date, new DateTimeZone('Asia/Jakarta')));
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

    public function getFormattedSingleTimes($time): string
    {
        if ($time === null) {
            return '-';
        }

        $formatted_time = $this->formattedDate('HH.mm')->format(new DateTime($time));

        return "$formatted_time WIB";
    }

    public function getFormattedDateWithTimezone($date, $custom_format): string
    {
        $today = new DateTime($date, new DateTimeZone('Asia/Jakarta'));
        $today->setTimezone(new DateTimeZone('UTC'));
        $formatted_date = $today->format($custom_format);
        return $formatted_date;
    }
}
