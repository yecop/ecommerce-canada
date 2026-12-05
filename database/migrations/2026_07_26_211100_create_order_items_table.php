<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            // Si el pedido se elimina, borramos sus detalles en cascada
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            
            // Si el producto se elimina del catálogo, conservamos el historial anulando solo el id
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            
            $table->integer('quantity');
            $table->integer('unit_price')->comment('Precio en centavos al momento exacto de la transacción');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};