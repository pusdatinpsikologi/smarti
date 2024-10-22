<?php

namespace App\Services;

use App\DTO\Tests\CreateTestCategory;
use App\Models\TestCategory;
use App\Models\TestComponent;
use Illuminate\Support\Facades\Auth;

class TestCategoryService
{
    public function createTestCategory(CreateTestCategory $formData)
    {
        $administrator = Auth::user();

        $newTestCategory = TestCategory::query()->create([
            'name' => $formData->categoryName,
            'created_by' => $administrator->email,
            'updated_by' => $administrator->email,
        ]);

        $testComponents = array_map(function ($component) {
            $test_component = TestComponent::whereCuid($component->id)->firstOrFail();
            return $test_component->id;
        }, $formData->testComponents);

        $newTestCategory->testComponents()->attach($testComponents, [
            'created_by' => $administrator->email,
            'updated_by' => $administrator->email,
        ]);

        return $newTestCategory;
    }

    public function getAllTestCategory()
    {
        $test_category_query = TestCategory::with('testComponents')->paginate(10);
        $test_category_metadata = collect($test_category_query->items())
            ->transform(
                fn($category) => (object) [
                    'id' => $category->app_id,
                    'name' => $category->name,
                    'components' => collect($category->testComponents)
                        ->transform(
                            fn($component) => (object) [
                                'id' => $component->app_id,
                                'name' => $component->name,
                            ]
                        )
                        ->all(),
                    'total_component' => $category->testComponents->count(),
                ]
            )
            ->all();

        $test_categories = (object) [
            'categories' => $test_category_metadata,
            'item_per_page' => $test_category_query->perPage(),
            'current_page' => $test_category_query->currentPage(),
            'last_page' => $test_category_query->lastPage(),
            'total' => $test_category_query->total(),
        ];

        return $test_categories;
    }
}
