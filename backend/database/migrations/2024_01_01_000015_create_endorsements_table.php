<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('endorsements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('endorser_id');
            $table->uuid('endorsee_id');
            $table->uuid('cohort_id');
            $table->string('type');
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('endorser_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('endorsee_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('cohort_id')->references('id')->on('cohorts')->cascadeOnDelete();
            $table->unique(['endorser_id', 'endorsee_id', 'cohort_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endorsements');
    }
};
