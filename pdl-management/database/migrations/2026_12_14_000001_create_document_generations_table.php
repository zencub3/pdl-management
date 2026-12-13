<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_generations', function (Blueprint $table) {
            $table->id();
            $table->uuid('reference')->unique();
            $table->foreignId('pdl_id')->constrained('pdls')->restrictOnDelete();
            $table->string('document_type', 80);
            $table->foreignId('computation_id')->nullable()
                ->constrained('gcta_computations')->nullOnDelete();
            $table->foreignId('generated_by')->constrained('users')->restrictOnDelete();
            $table->string('verification_status', 40)->default('draft');
            $table->string('template_version', 80);
            $table->timestamps();

            $table->index(['document_type', 'created_at']);
            $table->index(['pdl_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_generations');
    }
};
