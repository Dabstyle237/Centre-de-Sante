<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('blood_group')->nullable()->after('emergency_contact_phone');
            $table->text('medical_history')->nullable()->after('blood_group');
            $table->text('allergies')->nullable()->after('medical_history');
            $table->string('medical_record_number')->nullable()->unique()->after('allergies');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropUnique(['medical_record_number']);
            $table->dropColumn(['blood_group', 'medical_history', 'allergies', 'medical_record_number']);
        });
    }
};


