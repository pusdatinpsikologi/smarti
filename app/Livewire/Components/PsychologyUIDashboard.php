<?php

namespace App\Livewire\Components;

use App\Services\Dashboard;
use Livewire\Component;

class PsychologyUIDashboard extends Component
{
    private $dashboardService;
    public $transactionChartData = [];

    public $usersLabel = ['B2B User', 'B2C User', 'Praktisi'];
    public array $usersData;
    public int $total_projects;
    public int $total_tests;
    public $latest_project;
    public $paid_bills;
    public $unpaid_bills;
    public $total_bills;
    public $total_client;
    public $favorite_test;
    public $total_respondents;
    public $total_participants;
    public $feedbackList;
    public $feedbackPercentage;

    public function boot()
    {
        $this->dashboardService = new Dashboard();
    }

    public function mount()
    {
        $this->usersData = [
            $this->dashboardService->getAmountOfUsers()->B2B,
            $this->dashboardService->getAmountOfUsers()->B2C,
            0,
        ];

        $this->total_projects = $this->dashboardService->getTotalProjects();
        $this->total_tests = $this->dashboardService->getTotalTests();

        $this->latest_project = $this->dashboardService->getLatestProject();
        $this->paid_bills = $this->dashboardService->getPaymentTransaction()->paid_bills;
        $this->unpaid_bills = $this->dashboardService->getPaymentTransaction()->unpaid_bills;
        $this->total_bills = $this->dashboardService->getPaymentTransaction()->total_bills;
        $this->transactionChartData = [$this->paid_bills, $this->unpaid_bills];
        $this->total_client = $this->dashboardService->getTotalClient();
        $this->favorite_test = $this->dashboardService->getFavoriteTest();
        $this->total_respondents = $this->dashboardService->getTotalRespondents();
        $this->total_participants = $this->dashboardService->getTotalParticipants();
        $this->feedbackPercentage = $this->dashboardService->getFeedbackPercentage();

        $this->feedbackList = [
            (object) [
                'title' => 'Aplikasi crash atau keluar tiba-tiba',
                'percentage' => $this->feedbackPercentage[0],
            ],
            (object) [
                'title' => 'Layar tidak responsif (tidak bisa di-klik atau scroll)',
                'percentage' => $this->feedbackPercentage[1],
            ],
            (object) [
                'title' => 'Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik',
                'percentage' => $this->feedbackPercentage[2],
            ],
            (object) [
                'title' => 'Soal atau gambar tidak muncul dengan sempurna',
                'percentage' => $this->feedbackPercentage[3],
            ],
            (object) [
                'title' => 'Kesulitan mengirim jawaban atau menyelesaikan tes',
                'percentage' => $this->feedbackPercentage[4],
            ],
            (object) [
                'title' => 'Koneksi terputus atau tidak stabil',
                'percentage' => $this->feedbackPercentage[5],
            ],
            (object) [
                'title' => 'Aplikasi lambat saat membuka soal',
                'percentage' => $this->feedbackPercentage[6],
            ],
            (object) [
                'title' => 'Tombol atau navigasi tidak berfungsi',
                'percentage' => $this->feedbackPercentage[7],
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

    public function goToProjectDetail($id)
    {
        $this->redirectRoute('projects/{id}/detail', $id, navigate: true);
    }

    public function render()
    {
        return view('livewire.components.psychology-u-i-dashboard');
    }
}
