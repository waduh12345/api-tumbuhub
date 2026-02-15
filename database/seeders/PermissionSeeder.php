<?php

namespace Database\Seeders;

use App\Models\Package\Package;
use App\Models\Package\PackageFeature;
use App\Models\Program\ProgramLearning;
use App\Models\Program\ProgramLearningCategory;
use App\Models\Program\ProgramLearningQuiz;
use App\Models\Program\ProgramLearningQuizSale;
use App\Models\Program\ProgramLearningSale;
use App\Models\Spatie\Permission;
use App\Models\Spatie\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class PermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    // Define the prefix for permissions
    // This will be used to create permissions for each model
    private $prefixPermission = [
        'view',
        'show',
        'create',
        'update',
        'delete',
        'restore',
        'forceDelete',
        'export',
        'import',
        'validate',
    ];

    // Guard name for the permissions
    private $guardName = 'api';

    // Superadmin can't do
    private $superAdminExcludePermission = [
    ];

    // List user permissions
    private $userPermissions = [
        'view'.User::class,
        'update'.User::class,
    ];

    // List owner permissions
    private $ownerPermissions = [
        'view'.User::class,
        'update'.User::class,
        'view'.ProgramLearningCategory::class,
        'show'.ProgramLearningCategory::class,
        'create'.ProgramLearningCategory::class,
        'update'.ProgramLearningCategory::class,
        'delete'.ProgramLearningCategory::class,
        'view'.ProgramLearning::class,
        'show'.ProgramLearning::class,
        'create'.ProgramLearning::class,
        'update'.ProgramLearning::class,
        'delete'.ProgramLearning::class,
        'view'.ProgramLearningQuiz::class,
        'show'.ProgramLearningQuiz::class,
        'create'.ProgramLearningQuiz::class,
        'update'.ProgramLearningQuiz::class,
        'delete'.ProgramLearningQuiz::class,
        'view'.ProgramLearningSale::class,
        'show'.ProgramLearningSale::class,
        'create'.ProgramLearningSale::class,
        'update'.ProgramLearningSale::class,
        'delete'.ProgramLearningSale::class,
        'view'.ProgramLearningQuizSale::class,
        'show'.ProgramLearningQuizSale::class,
        'create'.ProgramLearningQuizSale::class,
        'update'.ProgramLearningQuizSale::class,
        'delete'.ProgramLearningQuizSale::class,
        'view'.Package::class,
        'show'.Package::class,
        'create'.Package::class,
        'update'.Package::class,
        'delete'.Package::class,
        'view'.PackageFeature::class,
        'show'.PackageFeature::class,
        'create'.PackageFeature::class,
        'update'.PackageFeature::class,
        'delete'.PackageFeature::class,
        'view'.\App\Models\Package\PackageRegistration::class,
        'show'.\App\Models\Package\PackageRegistration::class,
        'create'.\App\Models\Package\PackageRegistration::class,
        'update'.\App\Models\Package\PackageRegistration::class,
        'delete'.\App\Models\Package\PackageRegistration::class,
        'view'.\App\Models\Package\PackagePayment::class,
        'show'.\App\Models\Package\PackagePayment::class,
        'create'.\App\Models\Package\PackagePayment::class,
        'update'.\App\Models\Package\PackagePayment::class,
        'delete'.\App\Models\Package\PackagePayment::class,
        'view'.\App\Models\Package\PackageRegistrationLog::class,
        'show'.\App\Models\Package\PackageRegistrationLog::class,
        'create'.\App\Models\Package\PackageRegistrationLog::class,
        'update'.\App\Models\Package\PackageRegistrationLog::class,
        'delete'.\App\Models\Package\PackageRegistrationLog::class,
    ];

    // List sales permissions
    private $salesPermissions = [
        'view'.User::class,
        'update'.User::class,
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Read all models exists
        $models = $this->getModelLists();

        // Create roles
        $roleSuperAdmin = Role::findOrCreate('superadmin', $this->guardName);
        $roleUser = Role::findOrCreate('user', $this->guardName);
        $roleOwner = Role::findOrCreate('owner', $this->guardName);
        $roleSales = Role::findOrCreate('sales', $this->guardName);
        $roleClientManager = Role::findOrCreate('client_manager', $this->guardName);
        $roleClientDirector = Role::findOrCreate('client_director', $this->guardName);

        // Loop through each model and create permissions
        foreach ($this->prefixPermission as $permission) {
            foreach ($models as $model) {
                $permissionName = $permission.$model;
                Permission::query()
                    ->where('name', $permissionName)
                    ->where('guard_name', $this->guardName)
                    ->firstOrCreate([
                        'name' => $permissionName,
                        'guard_name' => $this->guardName,
                    ]);

                // Assign permissions to roles
                if (in_array($permissionName, $this->userPermissions)) {
                    $roleUser->givePermissionTo($permissionName);
                }

                // Assign permissions to owner role
                if (in_array($permissionName, $this->ownerPermissions)) {
                    $roleOwner->givePermissionTo($permissionName);
                }

                // Assign permissions to sales role
                if (in_array($permissionName, $this->salesPermissions)) {
                    $roleSales->givePermissionTo($permissionName);
                }

                // Exclude superadmin permissions
                if (! in_array($permissionName, $this->superAdminExcludePermission)) {
                    $roleSuperAdmin->givePermissionTo($permissionName);
                }
            }
        }
    }

    /**
     * Get the list of models from the app directory.
     */
    private function getModelLists(): array
    {
        return collect(File::allFiles(app_path('Models')))
            ->filter(function ($file) {
                return $file->getExtension() === 'php';
            })
            ->map(function ($file) {
                $className = 'App\\Models\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname());

                return class_exists($className) ? $className : null;
            })
            ->filter()
            ->toArray();
    }
}
