<?php

namespace Database\Seeders;

use App\Models\TestComponent;
use Illuminate\Database\Seeder;

class CreateTestComponents extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createTestComponents();
    }

    public function createTestComponents()
    {
        $testComponents = [
            'Reading Comprehension (RC)',
            'Working Memory (WM)',
            'Quantitative (QT)',
            'Induction (IC)',
            'Visualization (VZ)',
            'Perceptual Speed (PS)',
            'Career & Interest',
        ];

        foreach ($testComponents as $testComponent) {
            TestComponent::query()->create([
                'name' => $testComponent,
                'created_by' => 'psychologyuiteams@mail.com',
                'updated_by' => 'psychologyuiteams@mail.com',
            ]);
        }
    }
}
