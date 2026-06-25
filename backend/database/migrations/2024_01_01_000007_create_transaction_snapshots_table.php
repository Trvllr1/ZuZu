<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_snapshots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('treasury_account_id');
            $table->string('external_id');
            $table->decimal('amount', 10, 2);
            $table->string('description');
            $table->timestamp('occurred_at');
            $table->json('raw_json');
            $table->timestamps();

            $table->foreign('treasury_account_id')->references('id')->on('treasury_accounts')->cascadeOnDelete();
            $table->index(['treasury_account_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_snapshots');
    }
};
