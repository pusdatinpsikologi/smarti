<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use Livewire\Component;

class FeedbackCard extends Component
{
    public $myTests;
    private $dateService;

    public function boot()
    {
        $this->dateService = new DateService();
    }

    public function getScheduledDates($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTimes($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function goToFeedbackPage($testId)
    {
        $this->redirectRoute('my-test/{id}/feedback', $testId, navigate: true);
    }

    public function render()
    {
        return view('livewire.components.feedback-card');
    }
}
