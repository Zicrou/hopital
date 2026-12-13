<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations, discarding legacy prescription text.
     */
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn('prescription');
        });

        Schema::table('consultation_revisions', function (Blueprint $table) {
            $table->dropColumn('prescription');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->longText('prescription')->nullable();
        });

        Schema::table('consultation_revisions', function (Blueprint $table) {
            $table->longText('prescription')->nullable();
        });
    }
};
