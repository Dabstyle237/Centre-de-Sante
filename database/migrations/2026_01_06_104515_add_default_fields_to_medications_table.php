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
        Schema::table('medications', function (Blueprint $table) {
            $table->string('default_dosage')->nullable()->comment('Dosage par défaut');
            $table->string('default_duration')->nullable()->comment('Durée par défaut');
            $table->text('default_instructions')->nullable()->comment('Instructions par défaut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('medications', function (Blueprint $table) {
            $table->dropColumn(['default_dosage', 'default_duration', 'default_instructions']);
        });
    }
};
