<?php

namespace App\Livewire\Components;

use App\Services\DateService;
use App\Services\FavoriteTestService;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class AvailableCard extends Component
{
    private $favorite_test_service;
    private $dateService;

    #[Reactive]
    public $availableTests = [];

    public $inFavourite = false;
    public $disableFavourite = false;

    public function boot()
    {
        $this->favorite_test_service = new FavoriteTestService();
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
        $this->favorite_test_service->setFavoriteTest($testId);
        $this->js('window.location.reload()');
    }

    public function render()
    {
        return view('livewire.components.available-card');
    }
}
