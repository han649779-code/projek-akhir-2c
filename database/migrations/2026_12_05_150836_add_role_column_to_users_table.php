<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('recipient');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom role karena sudah dikelola
        // oleh migration add_role_to_users_table.
    }
};