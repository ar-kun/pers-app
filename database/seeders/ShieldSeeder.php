<?php

namespace Database\Seeders;

use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Department","View:Department","Create:Department","Update:Department","Delete:Department","Restore:Department","ForceDelete:Department","ForceDeleteAny:Department","RestoreAny:Department","Replicate:Department","Reorder:Department","ViewAny:Member","View:Member","Create:Member","Update:Member","Delete:Member","Restore:Member","ForceDelete:Member","ForceDeleteAny:Member","RestoreAny:Member","Replicate:Member","Reorder:Member","ViewAny:Position","View:Position","Create:Position","Update:Position","Delete:Position","Restore:Position","ForceDelete:Position","ForceDeleteAny:Position","RestoreAny:Position","Replicate:Position","Reorder:Position","ViewAny:Post","View:Post","Create:Post","Update:Post","Delete:Post","Restore:Post","ForceDelete:Post","ForceDeleteAny:Post","RestoreAny:Post","Replicate:Post","Reorder:Post","ViewAny:Type","View:Type","Create:Type","Update:Type","Delete:Type","Restore:Type","ForceDelete:Type","ForceDeleteAny:Type","RestoreAny:Type","Replicate:Type","Reorder:Type","ViewAny:Written","View:Written","Create:Written","Update:Written","Delete:Written","Restore:Written","ForceDelete:Written","ForceDeleteAny:Written","RestoreAny:Written","Replicate:Written","Reorder:Written","ViewAny:ContactMessage","View:ContactMessage","Update:ContactMessage","View:CompanyView","Create:CompanyView","Update:CompanyView","create_vision","update_vision","delete_vision","create_mission","update_mission","delete_mission","publish_posts","archive_posts","review_writtens"]},{"name":"user","guard_name":"web","permissions":["ViewAny:Written","View:Written","Create:Written","Update:Written","Delete:Written"]},{"name":"admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","ViewAny:User","View:User","Create:User","Update:User","Delete:User","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","ViewAny:Department","View:Department","Create:Department","Update:Department","Delete:Department","ViewAny:Member","View:Member","Create:Member","Update:Member","Delete:Member","ViewAny:Position","View:Position","Create:Position","Update:Position","Delete:Position","ViewAny:Post","View:Post","Create:Post","Update:Post","Delete:Post","ViewAny:Type","View:Type","Create:Type","Update:Type","Delete:Type","ViewAny:Written","View:Written","Create:Written","Update:Written","Delete:Written","ViewAny:ContactMessage","View:ContactMessage","Update:ContactMessage","View:CompanyView","Create:CompanyView","Update:CompanyView","create_vision","update_vision","delete_vision","create_mission","update_mission","delete_mission","publish_posts","archive_posts","review_writtens"]}]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
