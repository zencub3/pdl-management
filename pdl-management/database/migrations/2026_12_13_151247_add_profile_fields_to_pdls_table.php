<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdls', function (Blueprint $table) {

            $table->string('case_number')->nullable();
            $table->text('charge_offense')->nullable();
            $table->string('place_of_arrest')->nullable();
            $table->string('committing_officer')->nullable();
            $table->text('arrest_circumstances')->nullable();
            $table->dateTime('arrest_datetime')->nullable();
            $table->text('previous_record')->nullable();
            $table->text('other_pending_case')->nullable();

            // Second emergency contact
            $table->string('emergency_contact_name_2')->nullable();
            $table->string('emergency_contact_relationship_2')->nullable();
            $table->text('emergency_contact_address_2')->nullable();
            $table->string('emergency_contact_number_2')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pdls', function (Blueprint $table) {
            $table->dropColumn([
                'case_number',
                'charge_offense',
                'place_of_arrest',
                'committing_officer',
                'arrest_circumstances',
                'arrest_datetime',
                'previous_record',
                'other_pending_case',
                'emergency_contact_name_2',
                'emergency_contact_relationship_2',
                'emergency_contact_address_2',
                'emergency_contact_number_2',
            ]);
        });
    }
};
