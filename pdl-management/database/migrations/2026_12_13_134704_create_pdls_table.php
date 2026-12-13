<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pdls', function (Blueprint $table) {
            $table->id();

            $table->string('pdl_number')->unique();

            // Personal information
            $table->string('surname');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('nickname')->nullable();
            $table->string('extension_name')->nullable();

            $table->date('birth_date')->nullable();
            $table->string('birthplace')->nullable();
            $table->string('sex')->nullable();
            $table->string('civil_status')->nullable();

            // Family information
            $table->unsignedInteger('number_of_children')->nullable();
            $table->string('spouse_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_maiden_name')->nullable();

            // Background information
            $table->text('permanent_address')->nullable();
            $table->string('religion')->nullable();
            $table->string('citizenship')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('occupation')->nullable();
            $table->text('skills')->nullable();

            // Emergency contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->text('emergency_contact_address')->nullable();
            $table->string('emergency_contact_number')->nullable();

            // Identification and medical information
            $table->text('distinguishing_features')->nullable();
            $table->text('medical_information')->nullable();

            // Admission information
            $table->date('admission_date');
            $table->string('committing_court')->nullable();

            // Administrative information
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('archived_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pdls');
    }
};
