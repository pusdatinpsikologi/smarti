<?php

namespace App\Services;

use App\Models\TestComponent;

class TestComponentService
{
    public function getAllTestComponent()
    {
        $list_of_test_component_query = TestComponent::all();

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
