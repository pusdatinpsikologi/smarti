<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\MyTestServices;
use Livewire\Component;

class AvailableCard extends Component
{
    private $testService;
    private $dateService;
    public $availableTests = [];

    public function boot()
    {
        $this->testService = new MyTestServices();
        $this->dateService = new DateService();
    }

    public function getScheduledDate()
    {
        return $this->dateService->getFormattedDate();
    }

    public function getScheduledTime()
    {
        return $this->dateService->getFormattedTime();
    }

    public function setFavoriteTest(string $testId)
    {
        $this->testService->setFavoriteTest($testId);
        $this->js('window.location.reload()');
    }

    public function render()
    {
        return view('livewire.components.available-card');
    }
}
