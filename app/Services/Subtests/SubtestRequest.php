<?php

namespace App\Services\Subtests;

class SubtestRequest
{
    public int $id;
    public string $name;
    public string $measuring_instrument;
    public string $component;

    public function __construct()
    {
        $this->id = '1';
        $this->name = '';
        $this->measuring_instrument = '';
        $this->component = '';
    }
}
