<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('constitutions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cohort_id');
            $table->integer('version')->default(1);
            $table->integer('voting_threshold')->default(50);
            $table->integer('grace_period_days')->default(7);
            $table->decimal('late_fee', 10, 2)->default(0);
            $table->integer('strike_limit')->default(3);
            $table->timestamps();

            $table->foreign('cohort_id')->references('id')->on('cohorts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('constitutions');
    }
};
