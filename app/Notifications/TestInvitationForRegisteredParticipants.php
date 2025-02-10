<?php

namespace App\Notifications;

use App\Services\DateService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestInvitationForRegisteredParticipants extends Notification
{
    use Queueable;
    protected $email;
    protected $name;
    protected $test_type;
    protected $start_date;
    protected $end_date;
    protected $shift;
    protected $company_name;
    protected $test_invitation_url;
    protected $voucher_code;
    private $dateService;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        string $email,
        string $name,
        string $test_type,
        string $start_date,
        string $end_date,
        string $shift,
        string $company_name,
        string $test_invitation_url,
        string $voucher_code
    ) {
        $this->email = $email;
        $this->name = $name;
        $this->test_type = $test_type;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->company_name = $company_name;
        $this->test_invitation_url = $test_invitation_url;
        $this->voucher_code = $voucher_code;
        $this->dateService = new DateService();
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
        return (new MailMessage())->view('email-template.test-invitation-for-registered-participants', [
            'name' => $this->name,
            'email' => $this->email,
            'test_type' => $this->test_type,
            'start_date' => $this->dateService->getFormattedDates($this->start_date),
            'end_date' => $this->end_date,
            'time' => $this->dateService->getFormattedTimes($this->start_date, $this->end_date),
            'shift' => $this->shift,
            'company_name' => $this->company_name,
            'test_invitation_url' => $this->test_invitation_url,
            'voucher_code' => $this->voucher_code,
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
