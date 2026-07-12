<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * WithoutModelEvents is intentionally not used: it would suppress the
     * HasUuids `creating` hook and leave UUID primary keys unset.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
    }
}
