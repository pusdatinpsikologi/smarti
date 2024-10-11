<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $tabSelected;
    public $tab;
    public $data;
    public function mount()
    {
        $this->tab = [
            (object) [
                'key' => 'test',
                'label' => 'Tes Psikologi',
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'test-category',
                'label' => 'Kategori Tes',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        // Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-8">
    {{-- tab & title --}}
    <div class="flex py-9 w-full relative">
        <h2 class="font-quicksand text-3xl font-bold absolute bottom-8">Tes Psikologi</h2>
        <div class="w-full justify-center flex items-end">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </div>
    </div>
    {{-- body --}}
    @if (!$this->data && $this->tabSelected == 'test')
        <x-flex-empty-data-ui :message="'Anda belum memiliki Tes Psikologi'" :icon="'clipboard-colorfull'" :btnMsg="'Buat Paket Tes Baru'" :btnLink="'/projects/add'" />
    @elseif(!$this->data && $this->tabSelected == 'test-category')
        <x-flex-empty-data-ui :message="'Anda belum memiliki Kategor Tes'" :icon="'multiple-questions-card'" :btnMsg="'Buat Paket Tes Baru'" :btnLink="'/projects/add'" />
    @endif
</div>
</div>
