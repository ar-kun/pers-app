<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->uuid('submission_key')->unique();
            $table->char('submission_hash', 64);
            $table->string('email', 254);
            $table->text('message');
            $table->string('source', 16);
            $table->string('locale', 2);
            $table->string('status', 16)->default('unread')->index();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index('created_at');
        });
        foreach (['ViewAny:ContactMessage', 'View:ContactMessage', 'Update:ContactMessage'] as $name) {
            $permission = Permission::findOrCreate($name, 'web');
            foreach (Role::where('guard_name', 'web')->whereIn('name', ['admin', 'super_admin'])->get() as $role) {
                $role->givePermissionTo($permission);
            }
        }
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        // Preserve customized permission grants on rollback.
    }
};
