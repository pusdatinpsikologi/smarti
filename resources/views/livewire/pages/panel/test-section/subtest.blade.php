<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
    }
}; ?>

<div>first subtest</div>
