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
        Schema::create('detail_barang_masuks', function (Blueprint $table) {

            $table->id();
        
            $table->foreignId('barang_masuk_id')
                ->constrained()
                ->onDelete('cascade');
        
            $table->foreignId('product_id')
                ->constrained()
                ->onDelete('cascade');
        
            $table->integer('qty_kirim');
        
            $table->integer('qty_terima');
        
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_barang_masuks');
    }
};
