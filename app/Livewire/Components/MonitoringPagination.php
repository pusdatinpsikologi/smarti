<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Str;

class MonitoringPagination extends Component
{
    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif
    public $allItems = []; // Semua data (dummy)

    public function mount()
    {
        $status = ['Aktif', 'Expired', 'Selesai'];
        // Membuat data dummy
        $this->allItems = collect(range(1, 100))
            ->map(function ($i) use ($status) {
                return [
                    'id' => $i,
                    'no_ujian' => 'UJN-' . str_pad($i, 4, '0', STR_PAD_LEFT), // No ujian misalnya UJN-0001
                    'nama_peserta' => "Peserta $i",
                    'email' => "peserta$i@example.com",
                    'status_tes' => $status[random_int(0, 2)], // Lulus atau Tidak Lulus secara bergantian
                    'tes_mulai' => now()->subDays(rand(1, 10))->format('d/m/y'), // Random tes mulai antara 1 hingga 10 hari lalu
                    'tes_selesai' => now()
                        ->addHours(rand(1, 3))
                        ->format('d/m/y'), // Random tes selesai antara 1 hingga 3 jam dari sekarang
                ];
            })
            ->toArray();
    }
    #[On('search something')]
    public function handleSearchUpdate($searchResult)
    {
        dd($searchResult);
    }

    public function checkStatus($status)
    {
        if ($status === 'Aktif') {
            return 'text-[#14B8A6]';
        } elseif (Str::lower($status) === 'selesai') {
            return 'text-[#1982D2]';
        } else {
            return 'text-[#EF4444]';
        }
    }

    // function pagination
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = max(1, min($page, $this->totalPages()));
        // dd(
        //     ceil(count($this->allItems) / $this->itemsPerPage) ==
        //         $this->currentPage
        // );
    }

    public function totalPages()
    {
        // Menghitung total halaman
        return ceil(count($this->allItems) / $this->itemsPerPage);
    }

    public function getRenderedItemsProperty()
    {
        // Mengambil data yang sudah difilter sesuai halaman
        $start = ($this->currentPage - 1) * $this->itemsPerPage;
        return array_slice($this->allItems, $start, $this->itemsPerPage);
    }

    public function render()
    {
        return view('livewire.components.monitoring-pagination');
    }
}
