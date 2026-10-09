<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('companies')->whereNull('deleted_at')->count() > 1) {
            throw new RuntimeException('Multiple active companies exist. Run public-data:check and reconcile before migrating; no records were changed.');
        }
        Schema::table('companies', function (Blueprint $table): void {
            $table->unsignedTinyInteger('active_slot')->nullable()->virtualAs('CASE WHEN deleted_at IS NULL THEN 1 ELSE NULL END');
            $table->unique('active_slot', 'companies_single_active_unique');
        });
        // Add permissions without re-syncing or discarding existing customized grants.
        foreach (['Create:CompanyView', 'Update:CompanyView'] as $name) {
            $permission = \Spatie\Permission\Models\Permission::findOrCreate($name, 'web');
            foreach (\Spatie\Permission\Models\Role::where('guard_name', 'web')->whereIn('name', ['admin', 'super_admin'])->get() as $role) {
                $role->givePermissionTo($permission);
            }
        }
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table): void {
            $table->dropUnique('companies_single_active_unique');
            $table->dropColumn('active_slot');
        });
        // Preserve grants on rollback: removing customized permissions would lose data.
    }
};
