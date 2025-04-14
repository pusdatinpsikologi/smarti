<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestResultForGuest extends Notification
{
    use Queueable;
    protected $purchased_test_id;
    protected $test_category_name;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $purchased_test_id, string $test_category_name)
    {
        $this->purchased_test_id = $purchased_test_id;
        $this->test_category_name = $test_category_name;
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
