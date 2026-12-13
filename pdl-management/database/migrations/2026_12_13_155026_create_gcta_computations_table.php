<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gcta_computations', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pdl_id')
                ->constrained('pdls')
                ->restrictOnDelete();

            $table->string('reference_number')->unique();

            // Case Information
            $table->string('case_number')->nullable();
            $table->text('offense')->nullable();
            $table->string('court')->nullable();

            // Detention Information
            $table->date('admission_date')->nullable();
            $table->date('commitment_date')->nullable();
            $table->date('sentence_start_date')->nullable();
            $table->date('computation_date');

            // Court-Imposed Sentence
            $table->unsignedInteger('sentence_years')->nullable();
            $table->unsignedInteger('sentence_months')->nullable();
            $table->unsignedInteger('sentence_days')->nullable();

            // Verified Computation Information
            $table->unsignedInteger('verified_time_served_days')
                ->nullable();

            $table->unsignedInteger('verified_sentence_total_days')
                ->nullable();

            // Supporting Information
            $table->text('remarks')->nullable();
            $table->text('supporting_reference')->nullable();
            $table->string('rules_reference')->nullable();

            // Verification Status
            $table->string('status')->default('draft');

            $table->foreignId('prepared_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();

            $table->index(['pdl_id', 'computation_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gcta_computations');
    }
};
