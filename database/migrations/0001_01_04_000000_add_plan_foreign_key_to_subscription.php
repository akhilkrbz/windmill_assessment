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
        Schema::table('subscription', function (Blueprint $table) {
            // Drop the existing plan_id column first
            $table->dropColumn('plan_id');

            // Add it back as a foreign key
            $table->foreignId('plan_id')
                  ->after('user_id')
                  ->constrained('plans')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['plan_id']);
            
            // Add back the original column without the constraint
            $table->integer('plan_id')->nullable()->index()->after('user_id');
        });
    }
};