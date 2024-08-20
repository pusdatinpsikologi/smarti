<?php

namespace App\Livewire\Components;

use App\Services\MyTests\MyTestServices;
use Livewire\Component;

class AvailableCard extends Component
{
    private $testService;
    public $availableTests = [];

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function getScheduledDate($test)
    {
        $start_date = $test->start_date;
        $start_date_parts = explode(' ', $start_date);

        $start_day = $start_date_parts[0];
        $start_month = $start_date_parts[1];
        $start_year = $start_date_parts[2];

        return $start_day . ' ' . $start_month . ' ' . $start_year;
    }

    public function getScheduleTime($test)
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

    public function setFavoriteTest(string $testId)
    {
        $this->testService->setFavoriteTest($testId);
    }

    public function render()
    {
        return view('livewire.components.available-card');
    }
}
