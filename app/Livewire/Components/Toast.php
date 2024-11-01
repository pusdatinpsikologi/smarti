<?php

namespace App\Livewire\Components;
use Illuminate\Support\Collection;
use Livewire\Attributes\Reactive;

use Livewire\Component;

class Toast extends Component
{
    public $classNames;
    public $icon;
    public $title;
    public $description;
    #[Reactive]
    public $status;
    public function mount()
    {
        $this->classNames = collect($this->classNames) ?? [];
    }
    public function render()
    {
        return view('livewire.components.toast');
    }
    public function toastHandler()
    {
        $this->dispatch('changeToast', !$this->status);
    }
}
