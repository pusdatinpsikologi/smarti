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
}
