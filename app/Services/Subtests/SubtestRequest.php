<?php

namespace App\Services\Subtests;

class SubtestRequest
{
    public int $id;
    public string $name;
    public string $measuring_instrument;
    public string $component;

    public function __construct($id, $name, $measuring_instrument, $component)
    {
        $this->id = $id;
        $this->name = $name;
        $this->measuring_instrument = $measuring_instrument;
        $this->component = $component;
    }
}
