<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_allowances', function (Blueprint $table) {

            $table->id();

            $table->foreignId('gcta_computation_id')
                ->constrained('gcta_computations')
                ->restrictOnDelete();

            // CPI, GCTA or TASTM
            $table->string('allowance_type');

            // Applicable Period
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();

            // Recorded Allowance
            $table->unsignedInteger('credited_days');

            // Supporting Information
            $table->string('reference_number')->nullable();
            $table->text('description')->nullable();
            $table->text('remarks')->nullable();

            // Verification
            $table->string('status')->default('pending');

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();

            $table->index([
                'gcta_computation_id',
                'allowance_type'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_allowances');
    }
};
