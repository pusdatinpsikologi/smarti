<?php

namespace App\DTO\Projects;

class CreateProject
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public $project_name,
        public array $company_target,
        public array $list_of_project_manager,
        public array $list_of_psychology_user,
        public array $list_of_supervisor,
        public array $list_of_support,
        public array $list_of_scheduled_test,
        public bool $isTestPackage,
        public string $package_description,
        public ?string $package_price = null,
        public ?string $package_thumbnail = null
    ) {
    }
}
