<?php

namespace App\Livewire\Components;

use Livewire\Component;

class PsychologyUIDashboard extends Component
{
    public $transactionLabel = ['paid', 'pending'];
    public $transactionData = [60850000, 11250000];

    public $usersLabel = ['B2B User', 'B2C User', 'Praktisi'];
    public $usersData = [65, 35, 85];

    public array $feedbackPercentage = [];

    public function mount()
    {
        $this->feedbackPercentage = [
            (object) [
                'title' => 'Aplikasi crash atau keluar tiba-tiba',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Layar tidak responsif (tidak bisa di-klik atau scroll)',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Soal atau gambar tidak muncul dengan sempurna',
                'percentage' => 30,
            ],
            (object) [
                'title' => 'Kesulitan mengirim jawaban atau menyelesaikan tes',
                'percentage' => 10,
            ],
            (object) [
                'title' => 'Koneksi terputus atau tidak stabil',
                'percentage' => 80,
            ],
            (object) [
                'title' => 'Aplikasi lambat saat membuka soal',
                'percentage' => 20,
            ],
            (object) [
                'title' => 'Tombol atau navigasi tidak berfungsi',
                'percentage' => 0,
            ],
        ];
    }

    public function goToTestMonitoring()
    {
        $this->redirectRoute('monitoring', navigate: true);
    }

    public function goToProject()
    {
        $this->redirectRoute('projects', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.psychology-u-i-dashboard');
    }
}
