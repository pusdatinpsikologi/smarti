<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class Pagination extends Component
{
    #[Reactive]
    public $itemsPerPage;

    #[Reactive]
    public $currentPage;

    public $allItems = [];

    public $dataReference;

    function setPage($page)
    {
        $this->dispatch('paginate item', $page);
    }

    public function totalPages()
    {
        return ceil(count($this->dataReference) / $this->itemsPerPage);
    }

    public function render()
    {
        return view('livewire.components.pagination');
    }
}
