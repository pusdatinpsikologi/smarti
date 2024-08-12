<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

use App\Services\MyTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    private $testServices;
    public $subtest;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id)
    {
        $this->subtestId = $id;
    }
}; ?>

<div>Hasil Tes</div>
