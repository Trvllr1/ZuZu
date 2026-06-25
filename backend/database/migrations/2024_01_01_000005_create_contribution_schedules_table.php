<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contribution_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cycle_id');
            $table->uuid('member_id');
            $table->decimal('amount', 10, 2);
            $table->timestamp('due_date');
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('cycle_id')->references('id')->on('cycles')->cascadeOnDelete();
            $table->foreign('member_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contribution_schedules');
    }
};
