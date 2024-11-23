<?php

namespace App\Livewire\Components;

use Livewire\Attributes\On;
use Livewire\Component;

class LikertScaleQuestion extends Component
{
    public $inputs = [];
    public $uniqueId = 0;
    public $selected_dimension = [];
    public $selected_scales = [];

    public $dimensions = [];

    public $level = [];
    public $minimum_scales = [];
    public $maximum_scales = [];

    public $selected_level;
    public $selected_minimum_scale;
    public $selected_maximum_scale;

    public function mount()
    {
        $this->level = [
            (object) [
                'id' => '1',
                'name' => '1',
                'type' => 'level',
            ],
            (object) [
                'id' => '2',
                'name' => '2',
                'type' => 'level',
            ],
        ];

        $this->minimum_scales = [
            (object) [
                'id' => '1',
                'name' => '1',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => '2',
                'name' => '2',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => '3',
                'name' => '3',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => '4',
                'name' => '4',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => '5',
                'name' => '5',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => '6',
                'name' => '6',
                'type' => 'minimum-scale',
            ],
        ];

        $this->maximum_scales = [
            (object) [
                'id' => '1',
                'name' => '1',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => '2',
                'name' => '2',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => '3',
                'name' => '3',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => '4',
                'name' => '4',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => '5',
                'name' => '5',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => '6',
                'name' => '6',
                'type' => 'maximum-scale',
            ],
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];

        $this->dimensions = [
            (object) [
                'id' => 'Mudah',
                'name' => 'Mudah',
            ],
            (object) [
                'id' => 'Susah',
                'name' => 'Susah',
            ],
        ];

        $this->selected_level = (object) [
            'id' => '',
            'name' => 'Pilih',
            'type' => 'level',
        ];

        $this->selected_minimum_scale = (object) [
            'id' => '',
            'name' => 'Pilih',
            'type' => 'minimum-scale',
        ];

        $this->selected_maximum_scale = (object) [
            'id' => '',
            'name' => 'Pilih',
            'type' => 'maximum-scale',
        ];

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'level') {
            $this->selected_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'minimum-scale') {
            $this->selected_minimum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'maximum-scale') {
            $this->selected_maximum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function selectDimension($index, string $name)
    {
        $this->selected_dimension[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->dimension = $name;
    }

    public function selectScales($index, string $name)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->scale = $name;
    }

    public function addInput()
    {
        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function save()
    {
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.likert-scale-question');
    }
}
