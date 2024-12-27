<?php

namespace App\Livewire\Components;

use Livewire\Attributes\Reactive;
use Livewire\Component;

class Pagination extends Component
{
    #[Reactive]
    public $itemsPerPage;

    #[Reactive]
    public $totalPage;

    #[Reactive]
    public $currentPage;

    public $allItems = [];

    function setPage($page)
    {
        $this->dispatch('paginate item', $page);
    }

    public function totalPages()
    {
        return ceil($this->totalPage / $this->itemsPerPage);
    }

    public function render()
    {
        return view('livewire.components.pagination');
    }
}
