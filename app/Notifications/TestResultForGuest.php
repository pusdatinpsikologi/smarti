<?php

namespace App\Notifications;

use App\Services\DateService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestResultForGuest extends Notification
{
    use Queueable;
    private $dateService;
    protected $purchased_test_id;
    protected $test_category_name;
    protected $participant_name;
    protected $test_name;
    protected $start_date;
    protected $end_date;


    /**
     * Create a new notification instance.
     */
    public function __construct(string $purchased_test_id, string $test_category_name, string $participant_name, string $test_name, string $start_date, string $end_date)
    {
        $this->purchased_test_id = $purchased_test_id;
        $this->test_category_name = $test_category_name;
        $this->dateService = new DateService();
        $this->participant_name = $participant_name;
        $this->test_name = $test_name;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = null;
        if ($this->test_category_name === 'iq') {
            $url = url('/iq-result/' . $this->purchased_test_id);
        } else {
            $url = url('/career-interest-result/' . $this->purchased_test_id);
        }

        return (new MailMessage())->view('email-template.test-result-for-guest', [
            'url' => $url,
            'participant_name' => $this->participant_name,
            'start_date' => $this->dateService->getFormattedDates($this->start_date),
            'end_date' => $this->end_date,
            'time' => $this->dateService->getFormattedTimes($this->start_date, $this->end_date),
            'test_name' => $this->test_name,
        ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
