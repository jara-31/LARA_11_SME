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
    Schema::table('sales', function (Blueprint $table) {
        // Safely adds the columns the controller is looking for
        if (!Schema::hasColumn('sales', 'cash_sales')) {
            $table->decimal('cash_sales', 10, 2)->after('sale_date')->default(0);
        }
        if (!Schema::hasColumn('sales', 'card_sales')) {
            $table->decimal('card_sales', 10, 2)->after('cash_sales')->default(0);
        }
        if (!Schema::hasColumn('sales', 'ewallet_sales')) {
            $table->decimal('ewallet_sales', 10, 2)->after('card_sales')->default(0);
        }
        if (!Schema::hasColumn('sales', 'total_sales')) {
            $table->decimal('total_sales', 10, 2)->after('ewallet_sales')->default(0);
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            //
        });
    }
};
