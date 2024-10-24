<?php

namespace App\Services;

use App\Models\Project;

class ProjectServices
{
    public function getAllProjects($testStatus = null)
    {
        $project_query = Project::with(['companies', 'scheduledTests.tests'])
            ->whereHas('scheduledTests.tests', function ($query) use ($testStatus) {
                if ($testStatus) {
                    $query->where('status', $testStatus);
                }
            })
            ->get();

        $list_of_project = collect($project_query)
            ->transform(
                fn($project) => (object) [
                    'id' => $project->app_id,
                    'code' => $project->code,
                    'name' => $project->name,
                    'company' => collect($project->companies)
                        ->transform(
                            fn($company) => (object) [
                                'id' => $company->app_id,
                                'name' => $company->name,
                            ]
                        )
                        ->all(),
                ]
            )
            ->all();

        return $list_of_project;
    }

    public function getProjectById(string $projectId)
    {
    }
}
