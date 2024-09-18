<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ParticipantFilling extends Form
{
    public string $participant_name = '';
    public string $email_address = '';
    public string $gender_type = '';
    public string $birth_date = '';

    public function validated()
    {
        return $this->validate([
            'participant_name' => ['required', 'string', 'max:255'],
            'email_address' => ['required', 'string', 'max:255'],
            'gender_type' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'string', 'max:255'],
        ]);
    }

    public function clearInputFilling()
    {
        $this->participant_name = '';
        $this->email_address = '';
        $this->gender_type = '';
        $this->birth_date = '';
    }
}
