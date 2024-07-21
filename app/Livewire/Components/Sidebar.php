<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Route;
use Livewire\Component;

class Sidebar extends Component
{
    public $currentRouteName;
    public function render()
    {
        $this->currentRouteName = Route::currentRouteName();
        return view('livewire.components.sidebar');
    }
}
