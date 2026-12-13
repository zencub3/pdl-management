<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdls', function (Blueprint $table) {
            $table->date('commitment_date')->nullable();
            $table->date('impression_date')->nullable();
            $table->date('manifesto_signed_date')->nullable();

            $table->string('counsel_name')->nullable();
            $table->string('counsel_roll_number')->nullable();
            $table->string('counsel_ibp_number')->nullable();
            $table->date('counsel_certification_date')->nullable();

            $table->string('administrative_officer')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pdls', function (Blueprint $table) {
            $table->dropColumn([
                'commitment_date',
                'impression_date',
                'manifesto_signed_date',
                'counsel_name',
                'counsel_roll_number',
                'counsel_ibp_number',
                'counsel_certification_date',
                'administrative_officer',
            ]);
        });
    }
};
