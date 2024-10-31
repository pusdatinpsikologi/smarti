<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;

class Tests
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $description = '';

    #[Validate('required|string|max:255')]
    public string $test_type = '';

    #[Validate('required|string|max:255')]
    public string $duration = '';

    #[Validate('required|string|max:255')]
    public string $total_score = '';

    #[Validate('required|')]
    public string $is_use_camera = '';

    #[Validate('required|')]
    public string $is_use_automatic_assessment = '';

    #[Validate('required|')]
    public string $is_show_test_result = '';
}
