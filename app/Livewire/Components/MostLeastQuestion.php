<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMostLeast;
use Livewire\Component;
use App\Services\QuestionServices;
use Livewire\Attributes\On;

class MostLeastQuestion extends Component
{
    private $questionServices;

    public $inputs = [];
    public $uniqueId = 0;
    public $selected_dimension = [];
    public $selected_scales = [];
    public $selected_category;
    public $questionType;

    public $categories = [];
    public $dimensions = [];
    public $scales = [];
    public $isScaleNameIsSame;

    public function boot()
    {
        $this->questionServices = new QuestionServices();
    }

    public function mount()
    {
        $this->categories = [
            (object) [
                'id' => 1,
                'name' => 'Ipsative-Activity Preferences (AM)',
                'type' => 'category',
            ],
            (object) [
                'id' => 2,
                'name' => 'Ipsative-Occupation Preferences (PM)',
                'type' => 'category',
            ],
        ];

        $this->selected_category = (object) [
            'id' => '',
            'name' => 'Pilih Kategori',
            'type' => 'category',
        ];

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

        $this->dimensions = $this->questionServices->getListOfDimension();
        $this->scales = $this->questionServices->getListOfScales();

        $this->isScaleNameIsSame = false;
    }

    public function resetFilledInput()
    {
        $this->inputs = [];
        $this->selected_dimension = [];
        $this->selected_scales = [];

        $this->inputs[] = (object) [
            'id' => 0,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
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
    public function setOption(string $option_name, string $option_id)
    {
        $this->selected_category = (object) [
            'id' => $option_id,
            'name' => $option_name,
            'type' => 'category',
        ];

        if (count($this->inputs) > 1 || $this->inputs[0]->item_code !== '') {
            $this->resetFilledInput();
        }
    }

    public function selectDimension($index, string $name)
    {
        $this->selected_dimension[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->dimension = $name;
        $this->scales = $this->questionServices->getListOfScales($name);
    }

    public function selectScales($index, string $name)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];
        $this->inputs[$index]->scale = $name;

        $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'AM' : 'PM';

        $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
            $category_prefix,
            $this->getScaleAbbrevations($this->selected_scales[$index]->name)
        );
    }

    public function getScaleAbbrevations($scale)
    {
        switch ($scale) {
            case 'Social Facilitating':
                return 'SF';
                break;
            case 'Managing':
                return 'MN';
                break;
            case 'Financial Analysis':
                return 'FA';
                break;
            case 'Basic Service':
                return 'BV';
                break;
            case 'Helping':
                return 'HL';
                break;
            case 'Artistic':
                return 'AR';
                break;
            case 'Social Sciences':
                return 'SS';
                break;
            case 'Personal Service':
                return 'PS';
                break;
            case 'Business Detail':
                return 'BD';
                break;
            case 'Data Processing':
                return 'DP';
                break;
            case 'Business Systems':
                return 'BY';
                break;
            case 'Quality Control':
                return 'QC';
                break;
            case 'Nature/Outdoor':
                return 'NO';
                break;
            case 'Mechanical':
                return 'MC';
                break;
            case 'Science':
                return 'SC';
                break;
            case 'Construction/Repair':
                return 'CR';
                break;
            case 'Influence':
                return 'IF';
                break;
            case 'Manual Work':
                return 'MW';
                break;
        }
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

    public function checkScaleNameIsSame($inputs)
    {
        $values = array_map(fn($item) => $item->scale, $inputs);

        if (count($values) !== count(array_unique($values))) {
            return true;
        }
        return false;
    }

    public function save()
    {
        $this->isScaleNameIsSame = $this->checkScaleNameIsSame($this->inputs);

        if (!$this->isScaleNameIsSame) {
            $newQuestion = new CreateMostLeast($this->questionType, $this->inputs);
            $this->questionServices->createMostLeastQuestion($newQuestion);
            $this->redirectRoute('question-bank', navigate: true);
        }
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.most-least-question');
    }
}
