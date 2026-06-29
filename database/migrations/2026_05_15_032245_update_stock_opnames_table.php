<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {

            $table->foreignId('product_id')
                  ->nullable()
                  ->after('id');

            $table->double('gudang')
                  ->default(0);

            $table->double('bar')
                  ->default(0);

            $table->double('total_stok')
                  ->default(0);

            $table->double('selisih_stok')
                  ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('stock_opnames', function (Blueprint $table) {

            $table->dropColumn([
                'product_id',
                'gudang',
                'bar',
                'total_stok',
                'selisih_stok'
            ]);
        });
    }
};