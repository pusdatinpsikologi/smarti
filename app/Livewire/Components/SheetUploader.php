<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithFileUploads;

class SheetUploader extends Component
{
    use WithFileUploads;

    #[Validate('required|mimes:xlsx,xls,csv|max:2048')]
    public $sheet;

    public function render()
    {
        return view('livewire.components.sheet-uploader');
    }
}
