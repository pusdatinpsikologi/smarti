<?php

namespace App\Services\Subtests;

class SubtestSettings
{
    public int $number_of_questions;
    public bool $is_have_time_limit;
}

class SubtestResponse
{
    public string $id;
    public string $name;
    public string $measuring_instrument;
    public string $component;
    public SubtestSettings $settings;
}
