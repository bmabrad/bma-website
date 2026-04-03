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
        Schema::create('launchpad_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('token', 36)->unique();
            $table->string('stripe_payment_id', 255)->index();
            $table->string('name', 255);
            $table->string('email', 255);
            $table->enum('status', ['pending', 'active', 'completed'])->default('pending')->index();
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('launchpad_tasks');
    }
};
