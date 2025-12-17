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
        Schema::table('aspirants', function (Blueprint $table) {
            // Add indexes for frequently queried columns
            $table->index('batch_id');
            $table->index('zone_id');
            $table->index('chapel_id');
            $table->index('is_installed');
            $table->index(['first_name', 'last_name'], 'aspirants_name_index');
            $table->index('created_at');
        });

        Schema::table('batches', function (Blueprint $table) {
            $table->index('status');
            $table->index('created_at');
        });

        Schema::table('phases', function (Blueprint $table) {
            $table->index(['batch_id', 'phase_number'], 'phases_batch_number_index');
            $table->index('status');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->index('phase_id');
            $table->index('status');
            $table->index(['phase_id', 'status'], 'attendances_phase_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('aspirants', function (Blueprint $table) {
            $table->dropIndex(['batch_id']);
            $table->dropIndex(['zone_id']);
            $table->dropIndex(['chapel_id']);
            $table->dropIndex(['is_installed']);
            $table->dropIndex('aspirants_name_index');
            $table->dropIndex(['created_at']);
        });

        Schema::table('batches', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('phases', function (Blueprint $table) {
            $table->dropIndex('phases_batch_number_index');
            $table->dropIndex(['status']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['phase_id']);
            $table->dropIndex(['status']);
            $table->dropIndex('attendances_phase_status_index');
        });
    }
};
