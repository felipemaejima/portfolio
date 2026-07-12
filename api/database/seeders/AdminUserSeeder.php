<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Auth\Enums\Role;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Create (or update) the single admin user from the configured credentials.
     *
     * Idempotent: keyed on the email so re-running never duplicates the admin.
     * The plain password is hashed by the User model's `hashed` cast.
     */
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (blank($email) || blank($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL and ADMIN_PASSWORD must be set to seed the admin user.'
            );
        }

        $admin = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config('admin.name', 'Admin'),
                'password' => $password,
            ],
        );

        // Role is guarded from mass assignment, so set it explicitly.
        $admin->role = Role::Admin;
        $admin->save();
    }
}
