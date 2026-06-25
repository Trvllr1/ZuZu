<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cohort_id');
            $table->uuid('proposer_id');
            $table->string('title');
            $table->text('description');
            $table->string('type')->default('general');
            $table->json('options')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('voting_ends_at')->nullable();
            $table->timestamps();

            $table->foreign('cohort_id')->references('id')->on('cohorts')->cascadeOnDelete();
            $table->foreign('proposer_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::create('votes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('proposal_id');
            $table->uuid('member_id');
            $table->string('vote');
            $table->text('reason')->nullable();
            $table->timestamps();

            $table->foreign('proposal_id')->references('id')->on('proposals')->cascadeOnDelete();
            $table->foreign('member_id')->references('id')->on('users')->cascadeOnDelete();
            $table->unique(['proposal_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
        Schema::dropIfExists('proposals');
    }
};
