<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('total_amount', 10, 2)->default(0)->after('total');
            $table->decimal('tax', 10, 2)->default(0)->after('total_amount');
            $table->string('payment_status')->default('pending')->after('tax');
            $table->date('due_date')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['total_amount', 'tax', 'payment_status', 'due_date']);
        });
    }
};
