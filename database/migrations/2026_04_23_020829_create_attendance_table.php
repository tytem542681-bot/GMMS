<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // In this project, `attendance` may already be created by another migration.
        // Make this migration safe to run to avoid "table already exists" failures.
        if (Schema::hasTable('attendance')) {
            return;
        }

        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gym_member_id');

            $table->date('check_in_date');
            $table->time('check_in_time');

            $table->date('check_out_date')->nullable();
            $table->time('check_out_time')->nullable();

            $table->decimal('duration_hours', 4, 2)->nullable();
            $table->string('activity_type', 255)->default('workout');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->foreign('gym_member_id')
                ->references('id')
                ->on('gym_members')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};
