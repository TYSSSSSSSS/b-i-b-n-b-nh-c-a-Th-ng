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
        Schema::table('products', function (Blueprint $table) {
            $table->string('vehicle_type')->nullable()->comment('tayga, xeso, pkl');
            $table->string('brand_slug')->nullable();
            $table->string('viscosity')->nullable()->comment('10W40, 5W40, etc.');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['vehicle_type', 'brand_slug', 'viscosity']);
        });
    }
};
