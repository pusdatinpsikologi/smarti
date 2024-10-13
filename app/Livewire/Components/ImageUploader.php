<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class ImageUploader extends Component
{
    use WithFileUploads;

    #[Validate('image|mimes:jpg,jpeg,png|max:5000')]
    public $image;

    public function render()
    {
        return view('livewire.components.image-uploader');
    }
}
