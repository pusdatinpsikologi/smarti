<?php

namespace App\Livewire\Components;

use Livewire\Component;
class ProjectsSelectBox extends Component
{
    public $itemSelected;
    public $array_selections;
    public $group_name;
    public $item_name;
    public $mode = null; // Set default null

    public function mount()
    {
        // Set default mode ke 'object' jika tidak diberikan
        if (is_null($this->mode)) {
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
