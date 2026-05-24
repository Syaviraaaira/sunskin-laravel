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
        Schema::table('consultations', function (Blueprint $table) {
            $table->text('notable_effects')->nullable()->after('skin_problem');
            // Change skin_problem to text to support longer JSON or comma-separated lists
            $table->text('skin_problem')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultations', function (Blueprint $table) {
            $table->dropColumn('notable_effects');
            $table->string('skin_problem')->change();
        });
    }
};
