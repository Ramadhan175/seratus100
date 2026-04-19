<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add role column to admins table if it doesn't exist
        if (Schema::hasTable('admins') && !Schema::hasColumn('admins', 'role')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->string('role')->default('admin');
            });
        }

        // Add role column to siswa table if it doesn't exist
        if (Schema::hasTable('siswa') && !Schema::hasColumn('siswa', 'role')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->string('role')->default('user');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admins') && Schema::hasColumn('admins', 'role')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }

        if (Schema::hasTable('siswa') && Schema::hasColumn('siswa', 'role')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
