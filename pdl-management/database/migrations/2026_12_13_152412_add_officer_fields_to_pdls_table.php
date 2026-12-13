<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pdls', function (Blueprint $table) {
            $table->string('receiving_officer')->nullable();
            $table->string('interviewing_officer')->nullable();
            $table->string('reviewing_officer')->nullable();
            $table->string('provincial_warden')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pdls', function (Blueprint $table) {
            $table->dropColumn([
                'receiving_officer',
                'interviewing_officer',
                'reviewing_officer',
                'provincial_warden',
            ]);
        });
    }
};
