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

    public function getSingleTestCategory($id)
    {
        $test_category_query = TestCategory::with('testComponents')->where('app_id', $id)->first();

        $test_category_metadata = (object) [
            'id' => $test_category_query->app_id,
            'name' => $test_category_query->name,
            'components' => collect($test_category_query->testComponents)
                ->transform(
                    fn($component) => (object) [
                        'id' => $component->app_id,
                        'name' => $component->name,
                        'type' => 'test-category-component',
                    ]
                )
                ->all(),
            'total_component' => $test_category_query->testComponents->count(),
        ];

        return $test_category_metadata;
    }

    public function editTestCategory(string $id, CreateTestCategory $formData)
    {
        $administrator = Auth::user();

        $newTestCategory = TestCategory::whereCuid($id)->first();
        $newTestCategory->name = $formData->categoryName;
        $newTestCategory->created_by = $administrator->email;
        $newTestCategory->updated_by = $administrator->email;
        $newTestCategory->save();

        $testComponents = array_map(function ($component) {
            $test_component = TestComponent::whereCuid($component->id)->firstOrFail();
            return $test_component->id;
        }, $formData->testComponents);

        $newTestCategory->testComponents()->syncWithPivotValues(
            $testComponents,
            ['created_by' => $administrator->email, 'updated_by' => $administrator->email]
        );

        return $newTestCategory;
    }

    public function getAllTestCategory($offset, $query_params = null)
    {
        $test_category_query = TestCategory::with('testComponents')
            ->when($query_params, function ($query) use ($query_params) {
                return $query->whereLike('name', '%' . $query_params . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($offset, ['*'], 'page', 1);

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

    public function getTestCategoryOptions()
    {
        $test_category_query = TestCategory::with('testComponents')->get();

        $test_category = collect($test_category_query)
            ->transform(
                fn($category) => (object) [
                    'id' => $category->app_id,
                    'name' => $category->name,
                    'components' => collect($category->testComponents)
                        ->transform(
                            fn($component) => (object) [
                                'id' => $component->id,
                                'app_id' => $component->app_id,
                                'name' => $component->name,
                                'type' => 'test-component'
                            ]
                        )
                        ->all(),
                    'type' => 'test-category-component',
                ]
            )
            ->all();

        return $test_category;
    }
}
