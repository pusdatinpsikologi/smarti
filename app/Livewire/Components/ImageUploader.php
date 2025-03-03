<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

class ImageUploader extends Component
{
    use WithFileUploads;

    public $withPreview = false;

    public $is_use_exsiting_image = false;
    public string|null $existing_image = '';

    public $isDisabled = false;

    #[Validate('image|max:2048')]
    public $image;

    public function showImageValidation()
    {
        $this->dispatch('show-toast-error', title: __('File'), description: __('Ukuran File terlalu besar, maksimum 2MB'));
    }

    public function uploadedImageTemporary()
    {
        $this->dispatch('the thumbnail is not empty', $this->image->getClientOriginalName());
    }

    #[On('please upload question image')]
    public function storeQuestionImage()
    {
        $this->image->storeAs('private/questions', $this->image->getClientOriginalName());
    }

    #[On('please upload test thumbnail')]
    public function storeTestThumbnail()
    {
        $this->image->storeAs('private/thumbnails', $this->image->getClientOriginalName());
    }

    #[On('please upload project thumbnail')]
    public function storeProjectThumbnail()
    {
        $this->image->storeAs('private/projects', $this->image->getClientOriginalName());
    }

    #[On('please upload company thumbnail')]
    public function storeCompanyThumbnail()
    {
        $this->image->storeAs('private/companies', $this->image->getClientOriginalName());
    }

    #[On(('please upload proof of payment image'))]
    public function storeProofOfPaymentImage()
    {
        $this->image->storeAs('private/invoices', $this->image->getClientOriginalName());
    }

    public function render()
    {
        return view('livewire.components.image-uploader');
    }
}
