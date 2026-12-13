<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('time_allowances', function (Blueprint $table) {

            $table->text('review_remarks')->nullable();

        });

        Schema::table('gcta_computations', function (Blueprint $table) {

            $table->text('review_remarks')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('time_allowances', function (Blueprint $table) {

            $table->dropColumn('review_remarks');

        });

        Schema::table('gcta_computations', function (Blueprint $table) {

            $table->dropColumn('review_remarks');

        });
    }
};
