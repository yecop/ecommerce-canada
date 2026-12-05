<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Vinculado al usuario (si está registrado) o null (si es invitado)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            
            // Datos de facturación y envío
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone')->nullable();
            $table->text('shipping_address');
            
            // Integridad financiera (guardamos todo en centavos)
            $table->integer('subtotal');
            $table->integer('discount_amount')->default(0);
            $table->integer('total_amount');
            
            // Relación con cupones (si aplica)
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            
            // Estado logístico del pedido
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};