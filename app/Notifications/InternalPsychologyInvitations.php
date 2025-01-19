<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InternalPsychologyInvitations extends Notification
{
    use Queueable;
    protected $email;
    protected $name;
    protected $company_name;
    protected $invitation_url;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $email, string $name, string $company_name, string $invitation_url)
    {
        $this->email = $email;
        $this->name = $name;
        $this->company_name = $company_name;
        $this->invitation_url = $invitation_url;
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
    public function toMail(): MailMessage
    {
        return (new MailMessage())->view('email-template.internal-psychology-invitations', [
            'name' => $this->name,
            'email' => $this->email,
            'company_name' => $this->company_name,
            'invitation_url' => $this->invitation_url,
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
