<?php

namespace App\Services;

use App\Models\TestComponent;

class TestComponentService
{
    public function getAllTestComponent($component_id = null)
    {
        $list_of_test_component_query = TestComponent::query()
            ->when($component_id, function ($query) use ($component_id) {
                $query->where('id', $component_id);
            })
            ->get();

        $list_of_test_component = $list_of_test_component_query
            ->transform(
                fn($test_component) => (object) [
                    'id' => $test_component->app_id,
                    'name' => $test_component->name,
                    'type' => 'test-component',
                ]
            )
            ->all();

        return $list_of_test_component;
    }
}
