<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Reactive;
class ProjectsSelectBox extends Component
{
    public $config = null;
    public $itemSelected;
    public $array_selections;
    public $group_name;
    public $item_name;

    public $mode = null; // Set default null
    #[Reactive]
    public $disabled = false;

    public function mount()
    {
        if (is_null($this->config)) {
            $this->config = (object) [
                'border' => true,
                'rounded' => true,
                'icon' => false,
            ];
        }
        if (is_null($this->mode)) {
            // Set default mode ke 'object' jika tidak diberikan
            $this->mode = 'object';
        }
    }

    public function selectItem($value, $group, $item_name, $mode)
    {
        // Dispatch event to parent
        $this->itemSelected = $value;
        $this->dispatch('changeItem', $value, $group, $item_name, $mode);
    }
    public function render()
    {
        return view('livewire.components.projects-select-box');
    }
}
