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
        // This removes the duplicate columns you don't need
        if (Schema::hasColumn('sales', 'cash_amount')) {
            $table->dropColumn('cash_amount');
        }
        if (Schema::hasColumn('sales', 'card_amount')) {
            $table->dropColumn('card_amount');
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
