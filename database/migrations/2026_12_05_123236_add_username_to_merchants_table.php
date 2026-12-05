<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->string('username')->nullable()->after('id');
            $table->foreignId('user_id')->nullable()->change();
        });

        DB::table('merchants')
            ->whereNull('username')
            ->orderBy('id')
            ->get(['id'])
            ->each(function ($merchant) {
                DB::table('merchants')
                    ->where('id', $merchant->id)
                    ->update([
                        'username' => 'merchant-' . $merchant->id
                    ]);
            });

        Schema::table('merchants', function (Blueprint $table) {
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};