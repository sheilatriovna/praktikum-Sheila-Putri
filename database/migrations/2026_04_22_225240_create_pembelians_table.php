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
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id();
        
            $table->string('kode_pembelian')->unique();
            $table->date('tanggal');
        
            $table->foreignId('supplier_id')
                  ->constrained('supplier')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
        
            $table->text('keterangan')->nullable();
            $table->decimal('total', 15, 2)->default(0);
        
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelians');
    }
};
