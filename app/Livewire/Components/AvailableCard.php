<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\DigitalPsychotestService;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class AvailableCard extends Component
{
    private $digital_psychotest_service;
    private $dateService;

    #[Reactive]
    public $test;

    public $inFavourite = false;
    public $disableFavourite = false;

    public $fillColor;

    public function boot()
    {
        $this->digital_psychotest_service = new DigitalPsychotestService();
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->fillColor = $this->test->is_favorite ? '#1982D2' : 'none';
    }

    public function getScheduledDate()
    {
        return $this->dateService->getFormattedDate();
    }

    public function getScheduledDates($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTime()
    {
        return $this->dateService->getFormattedTime();
    }

    public function getScheduledTimes($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function setFavoriteTest(string $testId)
    {
        $isFavorite = $this->digital_psychotest_service->setFavoriteTest($testId);
        $this->fillColor = $isFavorite ? '#1982D2' : 'none';
    }

    public function render()
    {
        return view('livewire.components.available-card');
    }

    public function moveToPageDetail(string $testType, string $testId)
    {
        if ($testType === 'package') {
            $this->redirectRoute('digital-psychotest/package/{id}/detail', [$testId], navigate: true);
        }
        if ($testType === 'regular') {
            $this->redirectRoute('digital-psychotest/{id}/detail', [$testId], navigate: true);
        }
    }
}
