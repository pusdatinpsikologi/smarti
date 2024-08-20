<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTests\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    public $searchInput;
    public $favoriteTests = [];

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->favoriteTests = $this->testService->getFavoriteTest();
        dd($this->favoriteTests);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Favorit</h2>
</div>
