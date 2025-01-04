<?php

namespace App\DTO\Projects;

class UpdateProject
{
    /**
     * Create a new class instance.
     * @param array<int,mixed> $company_target
     * @param array<int,mixed> $list_of_project_manager
     * @param array<int,mixed> $list_of_psychology_user
     * @param array<int,mixed> $list_of_supervisor
     * @param array<int,mixed> $list_of_support
     * @param array<int,mixed> $list_of_scheduled_test
     */
    public function __construct(
        public string $project_id,
        public ?string $test_package_id,
        public string $project_name,
        public array $company_target,
        public string $target_type,
        public array $list_of_project_manager,
        public array $list_of_psychology_user,
        public array $list_of_supervisor,
        public array $list_of_support,
        public array $list_of_scheduled_test,
        public ?string $package_description = null,
        public ?string $package_price = null,
        public ?string $package_thumbnail = null,
        public bool $isTestPackage = false
    ) {
    }
}
