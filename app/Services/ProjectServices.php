<?php

namespace App\Services;

use App\DTO\Projects\CreateProject;
use App\Models\Company;
use App\Models\Project;
use App\Models\ScheduledTest;
use App\Models\TestPackage;
use App\Models\User;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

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
            'list_of_staff' => collect($project_query->users()->distinct('user_id')->get())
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

            if ($formdata->isTestPackage) {
                $new_scheduled_test->testPackages()->associate($new_test_package);
            }

            $new_scheduled_test->tests()->attach($scheduled_test->id);
            $new_project->scheduledTests()->attach($new_scheduled_test->id);
        }

        foreach ($formdata->company_target as $company_target) {
            $company = Company::whereCuid($company_target->id);
            $company_administrator = User::query()->where('company_id', $company->pluck('id'));

            $company->update(['phone_number' => $company_target->phone_number]);
            $company_administrator->update(['phone_number' => $company_target->phone_number]);

            $new_project->companies()->attach($company->pluck('id'));
        }

        if (isset($formdata->list_of_project_manager)) {
            foreach ($formdata->list_of_project_manager as $project_manager) {
                $user = User::whereCuid($project_manager->id)->firstOrFail();
                $role = Role::findByName('Manager Proyek');
                $permission = Permission::findByName(
                    $project_manager->access === 'Editor' ? 'edit-project' : 'view-project'
                );
                $role->givePermissionTo($permission);
                $user->assignRole($role);

                $new_project->users()->attach($user->id);
            }
        }

        if (isset($formdata->list_of_psychology_user)) {
            foreach ($formdata->list_of_psychology_user as $psychology_user) {
                $user = User::whereCuid($psychology_user->id)->firstOrFail();
                $role = Role::findByName('Psikolog');
                $permission = Permission::findByName(
                    $psychology_user->access === 'Editor' ? 'edit-project' : 'view-project'
                );
                $role->givePermissionTo($permission);
                $user->assignRole($role);

                $new_project->users()->attach($user->id);
            }
        }

        if (isset($formdata->list_of_supervisor)) {
            foreach ($formdata->list_of_supervisor as $supervisor) {
                $user = User::whereCuid($supervisor->id)->firstOrFail();
                $role = Role::findByName('Supervisor');
                $permission = Permission::findByName(
                    $supervisor->access === 'Editor' ? 'edit-project' : 'view-project'
                );
                $role->givePermissionTo($permission);
                $user->assignRole($role);

                $new_project->users()->attach($user->id);
            }
        }

        if (isset($formdata->list_of_support)) {
            foreach ($formdata->list_of_support as $support) {
                $user = User::whereCuid($support->id)->firstOrFail();
                $role = Role::findByName('Support');
                $permission = Permission::findByName($support->access === 'Editor' ? 'edit-project' : 'view-project');
                $role->givePermissionTo($permission);
                $user->assignRole($role);

                $new_project->users()->attach($user->id);
            }
        }

        return $new_project;
    }
}
