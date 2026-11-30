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
        Schema::create('sisat_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('sisat_activity_id')->constrained('sisat_activities')->cascadeOnDelete();
            $table->jsonb('results')->nullable(false);
            $table->timestamps();

            $table->index('company_id');
            $table->index(['company_id', 'sisat_activity_id']);
            $table->index(['sisat_activity_id', 'company_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sisat_results');
    }
};
