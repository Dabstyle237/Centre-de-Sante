<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('code')->nullable()->unique()->after('id');
            $table->string('availability')->nullable()->after('specialty');
            $table->string('room')->nullable()->after('availability');
            $table->string('status')->default('active')->after('room');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'availability', 'room', 'status']);
        });
    }
};


