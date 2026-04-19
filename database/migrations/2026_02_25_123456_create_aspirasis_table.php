<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaduan_id')
                  ->constrained()
                  ->onDelete('cascade');
            $table->foreignId('admin_id')
                  ->constrained('admins')
                  ->onDelete('cascade');
            $table->text('isi');
            $table->timestamps();
        });

        if (Schema::hasTable('pengaduans') && Schema::hasColumn('pengaduans', 'aspirasi')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->dropColumn('aspirasi');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduans') && ! Schema::hasColumn('pengaduans', 'aspirasi')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->text('aspirasi')->nullable()->after('status');
            });
        }

        Schema::dropIfExists('aspirasis');
    }
};
