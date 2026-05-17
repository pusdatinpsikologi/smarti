<?php

namespace App\Services;

use App\DTO\Projects\CreateProject;
use App\DTO\Projects\UpdateProject;
use App\Models\Company;
use App\Models\Project;
use App\Models\ScheduledTest;
use App\Models\Test;
use App\Models\TestPackage;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;

class ProjectServices
{
    public function getAllProjects($query_params = null, $testStatus = null)
    {
        $administrator_id = Auth::user()->id;

        $project_query = Project::with(['companies', 'users', 'scheduledTests.tests'])
            ->whereHas('users', function ($query) use ($administrator_id) {
                $query->where('user_id', $administrator_id);
            })
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->when($testStatus, function ($query) use ($testStatus) {
                $query->whereHas('scheduledTests.tests', function ($query) use ($testStatus) {
                    $query->where('status', $testStatus);
                });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $list_of_project = collect($project_query)
            ->transform(
                fn($project) => (object) [
                    'id' => $project->app_id,
                    'code' => $project->code,
                    'name' => $project->name,
                    'thumbnail' => $project->thumbnail,
                    'target_type' => $project->target_type,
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

    public function getFilteredRolePermission($user_query, $role_name)
    {
        $filtered_role_permission = [];
        foreach ($user_query as $user) {
            if ($user->role_permission !== null) {
                foreach ($user->role_permission as $role_permission) {
                    if ($role_permission->role === $role_name) {
                        $filtered_role_permission[] = (object) [
                            'id' => $user->id,
                            'name' => $user->name,
                            'role' => $role_permission->role,
                            'is_default' => $role_name === 'Manager Proyek' ? true : false,
                            'access' => $role_permission->permission === 'view-project' ? 'Viewer' : 'Editor',
                        ];
                    }
                }
            }
        }

        return $filtered_role_permission;
    }

    public function getRolePermission($project_user_assignment)
    {
        if (isset($project_user_assignment->role_permission)) {
            return array_map(function ($role_permission) {
                return (object) [
                    'role' => $role_permission['role'],
                    'permission' => $role_permission['permission'],
                ];
            }, $project_user_assignment->role_permission);
        }

        return null;
    }

    public function getProjectById(string $projectId)
    {
        $administrator = Auth::user();

        $project_query = Project::with([
            'companies',
            'users',
            'scheduledTests.tests.subtests',
            'scheduledTests.testPackages',
        ])
            ->where('app_id', $projectId)
            ->first();

        $user_role_permission = $project_query->users
            ->filter(function ($user) {
                return $user->pivot->role_permission !== null;
            })
            ->map(function ($user) {
                return (object) [
                    'id' => $user->app_id,
                    'name' => $user->name,
                    'role_permission' => $this->getRolePermission($user->pivot),
                ];
            })
            ->all();

        $role_permission_access = array_find($user_role_permission, function ($user) use ($administrator) {
            return $user->id === $administrator->app_id;
        });

        $project = (object) [
            'id' => $project_query->app_id,
            'code' => $project_query->code,
            'name' => $project_query->name,
            'target_type' => $project_query->target_type,
            'thumbnail' => $project_query->thumbnail,
            'permission' => $role_permission_access->role_permission[0]->permission,
            'list_of_company' => collect($project_query->companies)
                ->transform(
                    fn($company) => (object) [
                        'id' => $company->app_id,
                        'name' => $company->name,
                        'pic_name' => $company->pic_name,
                        'phone_number' => $company->phone_number,
                    ]
                )
                ->all(),
            'is_collective' => $project_query->is_collective,
            'list_of_project_manager' => $this->getFilteredRolePermission($user_role_permission, 'Manager Proyek'),
            'list_of_psychology_user' => $this->getFilteredRolePermission($user_role_permission, 'Psikolog'),
            'list_of_supervisor' => $this->getFilteredRolePermission($user_role_permission, 'Supervisor'),
            'list_of_support' => $this->getFilteredRolePermission($user_role_permission, 'Support'),
            'list_of_scheduled_test' => collect($project_query->scheduledTests)
                ->transform(
                    fn($scheduled_test) => (object) [
                        'id' => $scheduled_test->app_id,
                        'test_parent_id' => $scheduled_test->tests->pluck('app_id')->first(),
                        'code' => $scheduled_test->code,
                        'title' => $scheduled_test->tests->pluck('name')->first(),
                        'description' => $scheduled_test->tests->pluck('description')->first(),
                        'thumbnail' => $scheduled_test->tests->pluck('thumbnail')->first(),
                        'totalQuestion' => $scheduled_test->tests
                            ->pluck('subtests')
                            ->first()
                            ->sum(function ($subtest) {
                                return $subtest->number_of_questions;
                            }),
                        'duration' => $scheduled_test->tests->pluck('duration')->first(),
                        'date' => $scheduled_test->start_date,
                        'start_time' => $scheduled_test->start_date,
                        'end_time' => $scheduled_test->end_date,
                        'shift' => $scheduled_test->shift,
                        'price' => $scheduled_test->basic_price,
                        'pricing_category' => $scheduled_test->pricing_category,
                        'status' => $scheduled_test->tests->first()->status,
                        'test_package_id' =>
                        $scheduled_test->testPackages == null ? null : $scheduled_test->testPackages->pluck('app_id')->first(),
                        'test_package_description' =>
                        $scheduled_test->testPackages == null ? null : $scheduled_test->testPackages->pluck('description')->first(),
                        'test_package_price' =>
                        $scheduled_test->testPackages == null ? null : $scheduled_test->testPackages->pluck('price')->first(),
                    ]
                )
                ->all(),
        ];

        return $project;
    }

    public function generateProjectCode()
    {
        $latest_code = Project::query()
            ->whereLike('code', '%' . 'PRJ' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 3);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }
        return 'PRJ' . $incremental_number;
    }

    public function generateScheduledTestCode()
    {
        $latest_code = ScheduledTest::query()
            ->whereLike('code', '%' . 'ST' . '%')
            ->latest('id')
            ->value('code');

        if ($latest_code) {
            $number = (int) substr($latest_code, 2);
            $incremental_number = str_pad($number + 1, 6, '0', STR_PAD_LEFT);
        } else {
            $incremental_number = '000001';
        }
        return 'ST' . $incremental_number;
    }

    public function setScheduledTestTime(string $date, string $time)
    {
        $datetime_string = $date . ' ' . str_replace('.', ':', $time);
        $datetime = new DateTime($datetime_string);

        return $datetime->format('Y-m-d H:i:s.u');
    }

    public function createProject(CreateProject $formdata)
    {
        $administrator_email = Auth::user()->email;

        $new_project = Project::query()->create([
            'name' => $formdata->project_name,
            'code' => $this->generateProjectCode(),
            'thumbnail' =>
            $formdata->package_thumbnail !== null ? '/private/projects/' . $formdata->package_thumbnail : null,
            'is_collective' => $formdata->isTestPackage,
            'target_type' => $formdata->target_type,
            'created_by' => $administrator_email,
        ]);

        if ($formdata->isTestPackage) {
            $new_test_package = TestPackage::query()->create([
                'name' => $formdata->project_name,
                'description' => $formdata->package_description,
                'thumbnail' =>
                $formdata->package_thumbnail !== null ? '/private/projects/' . $formdata->package_thumbnail : null,
                'price' => (int) $formdata->package_price,
                'created_by' => $administrator_email,
            ]);
        }

        $all_new_scheduled_test = [];
        foreach ($formdata->list_of_scheduled_test as $scheduled_test) {
            $new_scheduled_test = ScheduledTest::query()->create([
                'pricing_category' => $scheduled_test->pricing_category,
                'basic_price' => $scheduled_test->price,
                'duration' => $scheduled_test->duration,
                'start_date' => $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->start_time),
                'end_date' => $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->end_time),
                'shift' => $scheduled_test->shift,
                'code' => $this->generateScheduledTestCode(),
                'created_by' => $administrator_email,
            ]);

            $test_id = Test::whereCuid($scheduled_test->id)->first();
            $new_scheduled_test->tests()->attach($test_id);

            $new_project->scheduledTests()->attach($new_scheduled_test->id);

            if ($formdata->isTestPackage) {
                $new_scheduled_test->testPackages()->attach($new_test_package->id);
            }

            $all_new_scheduled_test[] = $new_scheduled_test;
        }

        if ($formdata->target_type === 'single') {
            $company = Company::whereCuid($formdata->company_target[0]->id);
            $company_pic_name = $company->pluck('pic_name')->first();
            $company_administrator = User::query()
                ->where('company_id', $company->pluck('id')->first())
                ->whereLike('name', '%' . $company_pic_name . '%')->first();

            if ($company_administrator !== null) {
                $company->update(['phone_number' => $formdata->company_target[0]->phone_number]);
                $company_administrator->update(['phone_number' => $formdata->company_target[0]->phone_number]);
            }


            foreach ($all_new_scheduled_test as $new_scheduled_test) {
                $new_scheduled_test->users()->attach($company_administrator->id);
            }

            if ($formdata->isTestPackage) {
                $new_test_package->users()->attach($company_administrator->id);
            }

            $new_project->companies()->attach($company->pluck('id'));
        }

        if ($formdata->target_type === 'all') {
            $all_participant = User::query()
                ->whereHas('roles', function ($query) {
                    $query->whereIn('name', ['B2C', 'B2B Admin', 'B2B User', 'Practitioner']);
                })
                ->get()
                ->all();

            foreach ($all_participant as $participant) {
                foreach ($all_new_scheduled_test as $new_scheduled_test) {
                    $new_scheduled_test->users()->attach($participant->id);
                }

                if ($formdata->isTestPackage) {
                    $new_test_package->users()->attach($participant->id);
                }

                $new_project->users()->attach($participant->id);
            }
        }

        if (isset($formdata->list_of_project_manager)) {
            foreach ($formdata->list_of_project_manager as $project_manager) {
                $user = User::whereCuid($project_manager->id)->firstOrFail();

                $new_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Manager Proyek',
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (isset($formdata->list_of_psychology_user)) {
            foreach ($formdata->list_of_psychology_user as $psychology_user) {
                $user = User::whereCuid($psychology_user->id)->firstOrFail();

                $new_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Psikolog',
                            'permission' => $psychology_user->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (isset($formdata->list_of_supervisor)) {
            foreach ($formdata->list_of_supervisor as $supervisor) {
                $user = User::whereCuid($supervisor->id)->firstOrFail();

                $new_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Supervisor',
                            'permission' => $supervisor->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (isset($formdata->list_of_support)) {
            foreach ($formdata->list_of_support as $support) {
                $user = User::whereCuid($support->id)->firstOrFail();

                $new_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Support',
                            'permission' => $support->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        return $new_project;
    }

    public function getStartDate($scheduled_test)
    {
        if ($scheduled_test->id !== $scheduled_test->test_parent_id) {
            return $scheduled_test->start_time;
        }
        return $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->start_time);
    }

    public function getEndDate($scheduled_test)
    {
        if ($scheduled_test->id !== $scheduled_test->test_parent_id) {
            return $scheduled_test->end_time;
        }
        return $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->end_time);
    }

    public function checkProjectThumbnail($formdata)
    {
        if (str_contains($formdata->package_thumbnail, 'private')) {
            return $formdata->package_thumbnail;
        }

        if ($formdata->package_thumbnail !== null) {
            return '/private/projects/' . $formdata->package_thumbnail;
        }

        return null;
    }

    public function updateProject(UpdateProject $formdata)
    {
        $administrator_email = Auth::user()->email;

        $selected_project = Project::whereCuid($formdata->project_id)->first();
        $selected_project->name = $formdata->project_name;
        $selected_project->thumbnail = $this->checkProjectThumbnail($formdata);
        $selected_project->target_type = $formdata->target_type;
        $selected_project->updated_by = $administrator_email;
        $selected_project->save();

        $project_user_assignment = Project::find($selected_project->id);

        $scheduled_test_ids = collect($formdata->list_of_scheduled_test)->pluck('id');
        $scheduled_tests = ScheduledTest::whereIn('app_id', $scheduled_test_ids)->get();
        $test_packages = TestPackage::where('app_id', $formdata->test_package_id)->first();

        if ($formdata->target_type === 'single') {
            $company_ids = [];
            $company_administrators = [];

            foreach ($formdata->company_target as $company_target) {
                $company = Company::whereCuid($company_target->id);
                $company_pic_name = $company->pluck('pic_name')->first();

                $company_administrator = User::query()
                    ->where('company_id', $company->pluck('id')->first())
                    ->whereLike('name', '%' . $company_pic_name . '%')->first();

                if ($company_administrator !== null) {
                    $company->update(['phone_number' => $company_target->phone_number]);
                    $company_administrator->update(['phone_number' => $company_target->phone_number]);

                    $company_ids[] = $company->pluck('id')->first();
                    $company_administrators[] = $company_administrator->id;
                }
            }

            $project_user_assignment->companies()->sync($company_ids);

            foreach ($scheduled_tests as $scheduled_test) {
                $scheduled_test->users()->sync($company_administrators);
            }

            if ($formdata->isTestPackage) {
                $test_packages->users()->sync($company_administrators);
            }
        }

        if ($formdata->target_type === 'all') {
            $all_participant = User::query()
                ->whereHas('roles', function ($query) {
                    $query->whereIn('name', ['B2C', 'B2B Admin', 'B2B User', 'Practitioner']);
                })
                ->get();


            $participant_ids = $all_participant->pluck('id')->toArray();

            foreach ($scheduled_tests as $scheduled_test) {
                $scheduled_test->users()->sync($participant_ids);
            }

            if ($formdata->isTestPackage) {
                $test_packages->users()->sync($participant_ids);
            }
        }

        $project_user_assignment->users()->detach();

        if (!empty($formdata->list_of_project_manager)) {
            foreach ($formdata->list_of_project_manager as $project_manager) {
                $user = User::whereCuid($project_manager->id)->firstOrFail();
                $selected_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Manager Proyek',
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (!empty($formdata->list_of_psychology_user)) {
            foreach ($formdata->list_of_psychology_user as $psychology_user) {
                $user = User::whereCuid($psychology_user->id)->firstOrFail();
                $selected_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Psikologi',
                            'permission' => $psychology_user->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (!empty($formdata->list_of_supervisor)) {
            foreach ($formdata->list_of_supervisor as $supervisor) {
                $user = User::whereCuid($supervisor->id)->firstOrFail();
                $selected_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Supervisor',
                            'permission' => $supervisor->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        if (!empty($formdata->list_of_support)) {
            foreach ($formdata->list_of_support as $support) {
                $user = User::whereCuid($support->id)->firstOrFail();
                $selected_project->users()->attach($user->id, [
                    'role_permission' => [
                        (object) [
                            'role' => 'Support',
                            'permission' => $support->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        return $selected_project;
    }

    public function deleteProjectById(string $project_id)
    {
        $deleted_project = Project::whereCuid($project_id)->first();
        $scheduled_tests = ScheduledTest::with(['projects', 'users', 'tests', 'purchasedTests'])
            ->whereHas('projects', function ($query) use ($deleted_project) {
                $query->where('project_id', $deleted_project->id);
            })
            ->get()
            ->all();

        foreach ($scheduled_tests as $scheduled_test) {
            $scheduled_test->tests()->detach();
            $scheduled_test->users()->detach();
            $scheduled_test->projects()->detach();
            $scheduled_test->testPackages()->detach();
            $scheduled_test->purchasedTests()->delete();
            $scheduled_test->purchasedTests()->detach();
            $scheduled_test->delete();
        }

        $deleted_project->companies()->detach();
        $deleted_project->users()->detach();
        $deleted_project->delete();
        return $deleted_project;
    }
}
