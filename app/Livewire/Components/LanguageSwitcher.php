<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class LanguageSwitcher extends Component
{
    public $locale;

    public function mount()
    {
        $this->locale = session('locale');
    }

    public function switchLanguage()
    {
        $this->locale = $this->locale === 'en' ? 'id' : 'en';

        Session::put('locale', $this->locale);
        App::setLocale($this->locale);
        $this->js('window.location.reload()');
    }

    public function render()
    {
        return view('livewire.components.language-switcher');
    }
}
