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
        Schema::create('food_surpluses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('merchant_id')
                  ->constrained('merchants')
                  ->cascadeOnDelete();

            $table->string('food_name');
            $table->text('description')->nullable();
            $table->integer('quantity');
            $table->dateTime('expired_at');
            $table->enum('status', ['available', 'claimed', 'expired'])
                  ->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_surpluses');
    }
};