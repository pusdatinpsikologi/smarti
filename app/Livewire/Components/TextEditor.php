<?php

namespace App\Livewire\Components;

use Livewire\Component;

class TextEditor extends Component
{
    public $value;
    const EVENT_VALUE_UPDATED = 'text_editor_value_updated';

    public function mount($value = '')
    {
        $this->value = $value;
    }

    public function updatedValue()
    {
        $this->dispatch(self::EVENT_VALUE_UPDATED, $this->value);
    }

    public function render()
    {
        return view('livewire.components.text-editor');
    }
}
