<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treasury_accounts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('cohort_id');
            $table->string('institution_name');
            $table->string('masked_account');
            $table->string('plaid_item_id');
            $table->string('status')->default('active');
            $table->timestamps();

            $table->foreign('cohort_id')->references('id')->on('cohorts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('treasury_accounts');
    }
};
