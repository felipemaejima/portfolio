<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user')->after('password');
            $table->text('description')->nullable()->after('role');
            $table->json('location')->nullable()->after('description');
            $table->json('availability')->nullable()->after('location');
            $table->json('work_modes')->nullable()->after('availability');
            $table->json('languages')->nullable()->after('work_modes');
            $table->string('profile_image')->nullable()->after('languages');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'description',
                'location',
                'availability',
                'work_modes',
                'languages',
                'profile_image',
            ]);
        });
    }
};
