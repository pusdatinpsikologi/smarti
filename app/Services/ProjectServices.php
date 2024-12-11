<?php

namespace App\Services;

use App\DTO\Projects\CreateProject;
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
                    'thumbnail' => $project->thumbnail,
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
        $project_query = Project::with(['companies', 'users.roles', 'scheduledTests.tests'])
            ->where('app_id', $projectId)
            ->first();

        $project = (object) [
            'id' => $project_query->app_id,
            'code' => $project_query->code,
            'name' => $project_query->name,
            'thumbnail' => $project_query->thumbnail,
            'list_of_company' => collect($project_query->companies)
                ->transform(
                    fn($company) => (object) [
                        'id' => $company->app_id,
                        'name' => $company->name,
                        'pic_name' => $company->pic_name,
                        'pic_phone_number' => $company->phone_number,
                    ]
                )
                ->all(),
            'list_of_staff' => collect($project_query->users)
                ->transform(
                    fn($user) => (object) [
                        'id' => $user->app_id,
                        'name' => $user->name,
                        'roles' => collect($user->roles)
                            ->transform(
                                fn($role) => (object) [
                                    'name' => $role->name,
                                    'area' => $role->area,
                                ]
                            )
                            ->filter(function ($role) {
                                return $role->area === 'projects';
                            })
                            ->values()
                            ->all(),
                    ]
                )
                ->all(),
            'list_of_scheduled_test' => collect($project_query->scheduledTests)
                ->transform(
                    fn($scheduled_test) => (object) [
                        'id' => $scheduled_test->app_id,
                        'code' => $scheduled_test->code,
                        'name' => $scheduled_test->tests->pluck('name')->first(),
                        'description' => $scheduled_test->tests->pluck('description')->first(),
                        'thumbnail' => $scheduled_test->tests->pluck('thumbnail')->first(),
                        'start_time' => $scheduled_test->start_date,
                        'end_time' => $scheduled_test->end_date,
                        'shift' => $scheduled_test->shift,
                        'price' => $scheduled_test->basic_price,
                        'status' => $scheduled_test->tests->first()->status,
                    ]
                )
                ->all(),
        ];

        return $project;
    }

    public function createProject(CreateProject $formdata)
    {
        dd($formdata);
    }
}
