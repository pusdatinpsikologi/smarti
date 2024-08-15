<?php

namespace App\Services\MyTests;

class TestRequest
{
    public string $id;
    public int $user_id;
    public string $name;
    public string $description;
    public string $start_date;
    public string $end_date;
    public string $shift;
    public string $status;
    public bool $is_use_camera;
    public bool $is_back_to_previous_question;
    public array $subtests;
    public int $price;

    public function __construct(
        $id,
        $user_id,
        $name,
        $description,
        $start_date,
        $end_date,
        $shift,
        $status,
        $is_use_camera,
        $is_back_to_previous_question,
        $subtests,
        $price
    ) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->name = $name;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->shift = $shift;
        $this->status = $status;
        $this->is_use_camera = $is_use_camera;
        $this->is_back_to_previous_question = $is_back_to_previous_question;
        $this->subtests = $subtests;
        $this->price = $price;
    }
}
