<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_metrics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('metric_type');
            $table->string('entity_type');
            $table->uuid('entity_id');
            $table->decimal('value', 10, 4);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['metric_type', 'entity_type', 'entity_id']);
        });

        Schema::create('fraud_signals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->string('severity')->default('low');
            $table->string('entity_type');
            $table->uuid('entity_id');
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['entity_type', 'entity_id']);
            $table->index('severity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_signals');
        Schema::dropIfExists('health_metrics');
    }
};
