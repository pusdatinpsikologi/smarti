<?php

namespace App\Livewire\Components;

use Livewire\Component;
class ProjectsSelectBox extends Component
{
    public $itemSelected;
    public $array_selections;
    public $group_name;
    public $item_name;

    public function mount()
    {
        // $this->itemSelected =
        //     $data_reference->$this->group_name->$this->item_name ??
        //     $this->array_selections[0];
    }

    public function selectItem($value, $group, $item_name)
    {
        // Dispatch event to parent
        $this->itemSelected = $value;
        $this->dispatch('changeItem', $value, $group, $item_name);
    }
    public function render()
    {
        return view('livewire.components.projects-select-box');
    }
}
