<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\LivewireFilepond\WithFilePond;

class ImageUpload extends Component
{
    use WithFilePond;

    #[Validate('image|max:1024')]
    public $image;

    public function save()
    {
        // store the file in the "photos" directory (temporary)
        $this->image->store(path: 'photos');
    }

    public function render()
    {
        return view('livewire.components.image-upload');
    }
}
