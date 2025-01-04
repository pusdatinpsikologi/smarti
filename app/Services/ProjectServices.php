<?php

namespace App\Services;

use App\DTO\Projects\CreateProject;
use App\DTO\Projects\UpdateProject;
use App\Models\Company;
use App\Models\CompanyScheduledTest;
use App\Models\Project;
use App\Models\ProjectUserAssignment;
use App\Models\ScheduledTest;
use App\Models\ScheduledTestUser;
use App\Models\Test;
use App\Models\TestPackage;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;

class ProjectServices
{
    public function getAllProjects($query_params = null, $testStatus = null)
    {
        $project_query = Project::with(['companies', 'scheduledTests.tests'])
            ->when($query_params, function ($query) use ($query_params) {
                $query->whereLike('name', '%' . $query_params . '%');
            })
            ->when($testStatus, function ($query) use ($testStatus) {
                $query->whereHas('scheduledTests.tests', function ($query) use ($testStatus) {
                    $query->where('status', $testStatus);
                });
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

        $project = (object) [
            'id' => $project_query->app_id,
            'code' => $project_query->code,
            'name' => $project_query->name,
            'target_type' => $project_query->target_type,
            'thumbnail' => $project_query->thumbnail,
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

                        'test_package_description' =>
                            $scheduled_test->testPackages == null ? null : $scheduled_test->testPackages->description,
                        'test_package_price' =>
                            $scheduled_test->testPackages == null ? null : $scheduled_test->testPackages->price,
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
            'thumbnail' => '/private/projects/' . $formdata->package_thumbnail,
            'is_collective' => $formdata->isTestPackage,
            'target_type' => $formdata->target_type,
            'created_by' => $administrator_email,
        ]);

        if ($formdata->isTestPackage) {
            $new_test_package = TestPackage::query()->create([
                'name' => $formdata->project_name,
                'description' => $formdata->package_description,
                'thumbnail' => '/private/projects/' . $formdata->package_thumbnail,
                'price' => (int) $formdata->package_price,
                'created_by' => $administrator_email,
            ]);
        }

        foreach ($formdata->list_of_scheduled_test as $scheduled_test) {
            $new_scheduled_test = ScheduledTest::query()->create([
                'pricing_category' => $scheduled_test->pricing_category,
                'basic_price' => $scheduled_test->price,
                'start_date' => $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->start_time),
                'end_date' => $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->start_time),
                'shift' => $scheduled_test->shift,
                'code' => $this->generateScheduledTestCode(),
                'created_by' => $administrator_email,
            ]);

            $test_id = Test::whereCuid($scheduled_test->id)->first();
            $new_scheduled_test->tests()->attach($test_id);
            $new_project->scheduledTests()->attach($new_scheduled_test->id);

            if ($formdata->isTestPackage) {
                $new_scheduled_test->testPackages()->associate($new_test_package);
            }
        }

        if ($formdata->target_type === 'all') {
            $all_company = Company::all()->whereNotIn('app_id', 'zgbckyfrrcl58n9')->all(); // perusahaan psikologi ui dikecualikan
            $all_b2b_client = User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'B2C');
                })
                ->get()
                ->all();

            foreach ($all_company as $company) {
                $new_project->companies()->attach($company->id);
                $new_scheduled_test->companies()->attach($company->id);
            }

            foreach ($all_b2b_client as $b2b_client) {
                $new_project->users()->attach($b2b_client->id);
                $new_scheduled_test->users()->attach($b2b_client->id);
            }
        }

        if ($formdata->target_type === 'single') {
            foreach ($formdata->company_target as $company_target) {
                $company = Company::whereCuid($company_target->id);
                $company_administrator = User::query()->where('company_id', $company->pluck('id'));

                $company->update(['phone_number' => $company_target->phone_number]);
                $company_administrator->update(['phone_number' => $company_target->phone_number]);

                $new_scheduled_test->companies()->attach($company->pluck('id'));
                $new_project->companies()->attach($company->pluck('id'));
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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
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
        return $this->setScheduledTestTime($scheduled_test->date, $scheduled_test->start_time);
    }

    public function updateProject(UpdateProject $formdata)
    {
        $administrator_email = Auth::user()->email;

        $selected_project = Project::whereCuid($formdata->project_id)->first();
        $selected_project->name = $formdata->project_name;
        $selected_project->thumbnail = str_contains($formdata->package_thumbnail, 'private')
            ? $formdata->package_thumbnail
            : '/private/projects/' . $formdata->package_thumbnail;
        $selected_project->is_collective = $formdata->isTestPackage;
        $selected_project->updated_by = $administrator_email;
        $selected_project->save();

        if ($formdata->isTestPackage) {
            $selected_test_package = TestPackage::whereCuid($formdata->test_package_id);
            $selected_test_package->truncate();

            $new_test_package = TestPackage::query()->create([
                'name' => $formdata->project_name,
                'description' => $formdata->package_description,
                'thumbnail' => $selected_project->thumbnail,
                'price' => (int) $formdata->package_price,
                'created_by' => $administrator_email,
            ]);
        }

        foreach ($formdata->list_of_scheduled_test as $scheduled_test) {
            $selected_scheduled_test = ScheduledTest::with('tests')->where('app_id', $scheduled_test->id);
            $selected_scheduled_test->truncate();

            $new_scheduled_test = ScheduledTest::query()->create([
                'pricing_category' => $scheduled_test->pricing_category,
                'basic_price' => $scheduled_test->price,
                'start_date' => $this->getStartDate($scheduled_test),
                'end_date' => $this->getEndDate($scheduled_test),
                'shift' => $scheduled_test->shift,
                'code' => $this->generateScheduledTestCode(),
                'created_by' => $administrator_email,
            ]);

            $scheduled_test_id =
                $scheduled_test->id !== $scheduled_test->test_parent_id
                    ? $scheduled_test->test_parent_id
                    : $scheduled_test->id;

            $test_id = Test::whereCuid($scheduled_test_id)->first();

            $new_scheduled_test->tests()->attach($test_id);
            $selected_project->scheduledTests()->attach($new_scheduled_test->id);

            if ($formdata->isTestPackage) {
                $new_scheduled_test->testPackages()->associate($new_test_package);
            }
        }

        $project_user_assignment = ProjectUserAssignment::where('project_id', $selected_project->id);
        $project_user_assignment->truncate();

        if ($formdata->target_type === 'all') {
            $all_company = Company::all()->whereNotIn('app_id', 'zgbckyfrrcl58n9')->all(); // perusahaan psikologi ui dikecualikan
            $all_b2b_client = User::query()
                ->whereHas('roles', function ($query) {
                    $query->where('name', 'B2C');
                })
                ->get()
                ->all();

            $company_ids = [];

            foreach ($all_company as $company) {
                $company_ids[] = $company->id;
            }
            $selected_project->companies()->sync($company_ids);
            $new_scheduled_test->companies()->sync($company_ids);

            $scheduled_test_users = ScheduledTestUser::where('scheduled_test_id', $new_scheduled_test->id);
            $scheduled_test_users->truncate();

            foreach ($all_b2b_client as $b2b_client) {
                $selected_project->users()->attach($b2b_client->id);
                $new_scheduled_test->users()->attach($b2b_client->id);
            }
        }

        if ($formdata->target_type === 'single') {
            foreach ($formdata->company_target as $company_target) {
                $company = Company::whereCuid($company_target->id);
                $company_administrator = User::query()->where('company_id', $company->pluck('id'));

                $company->update(['phone_number' => $company_target->phone_number]);
                $company_administrator->update(['phone_number' => $company_target->phone_number]);

                $new_scheduled_test->companies()->sync($company->pluck('id'));
                $selected_project->companies()->sync($company->pluck('id'));
            }
        }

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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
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
                            'permission' => $project_manager->access === 'Editor' ? 'edit-project' : 'view-project',
                        ],
                    ],
                ]);
            }
        }

        return $selected_project;
    }
}
