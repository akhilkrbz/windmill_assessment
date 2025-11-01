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
        Schema::create('subscription', function (Blueprint $table) {
            $table->id();
            // user_id references users.id
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('plan_id')->nullable()->index();
            $table->string('status', 20); // expected: active, cancelled
            $table->string('type', 20);   // expected: trial, paid
            $table->dateTime('trial_end_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('ended_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription');
    }
};
