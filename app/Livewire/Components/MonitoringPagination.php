<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class MonitoringPagination extends Component
{
    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif
    public $allItems = []; // Semua data (dummy)
    public $dataRefernce;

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
        $this->dataRefernce = $this->allItems;
    }
    #[On('search something')]
    public function handleSearchUpdate($searchResult)
    {
        $this->changeArray($searchResult);
    }
    public function changeArray($value)
    {
        $mathcingResult = [];
        foreach ($this->allItems as $item) {
            if (stripos($item['nama_peserta'], $value) !== false) {
                $mathcingResult[] = $item;
            } elseif (stripos($item['email'], $value) !== false) {
                $mathcingResult[] = $item;
            } elseif (stripos($item['no_ujian'], $value) !== false) {
                $mathcingResult[] = $item;
            }
        }
        if (count($mathcingResult) == 0) {
            $this->dataRefernce = $this->allItems;
            return;
        }
        $this->currentPage = 1;
        $this->dataRefernce = $mathcingResult;
    }
    public function selectItemPerPage($value)
    {
        $this->currentPage = 1;
        $this->itemsPerPage = $value;
    }

    // Function Pagination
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
        return ceil(count($this->dataRefernce) / $this->itemsPerPage);
    }

    public function getRenderedItemsProperty()
    {
        // Mengambil data yang sudah difilter sesuai halaman
        $start = ($this->currentPage - 1) * $this->itemsPerPage;
        return array_slice($this->dataRefernce, $start, $this->itemsPerPage);
    }

    public function render()
    {
        return view('livewire.components.monitoring-pagination');
    }
}
