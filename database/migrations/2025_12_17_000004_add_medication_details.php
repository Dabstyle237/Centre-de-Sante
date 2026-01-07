<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medications', function (Blueprint $table) {
            $table->date('expiration_date')->nullable()->after('price');
            $table->integer('min_stock')->default(0)->after('expiration_date');
            $table->string('supplier')->nullable()->after('min_stock');
            $table->string('category')->nullable()->after('supplier');
        });
    }

    public function down(): void
    {
        Schema::table('medications', function (Blueprint $table) {
            $table->dropColumn(['expiration_date', 'min_stock', 'supplier', 'category']);
        });
    }
};


