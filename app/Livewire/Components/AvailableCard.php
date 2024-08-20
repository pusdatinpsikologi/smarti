<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\MyTests\MyTestServices;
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

    public function getScheduledDate($test)
    {
        return $this->dateService->getScheduledDate($test);
    }

    public function getScheduledTime($test)
    {
        return $this->dateService->getScheduledTime($test);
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
