<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('food_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_surplus_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->index(['food_surplus_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('food_comments');
    }
};
