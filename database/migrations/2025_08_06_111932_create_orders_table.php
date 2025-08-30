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
            $table->foreignId('product_id')->constrained()->onDelete('cascade');

            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('address');
<<<<<<< HEAD
            $table->string('appartement')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('city');
            $table->integer('quantity')->default(1);
            $table->string('color')->nullable(); // 🔹 couleur choisie
            $table->string('size')->nullable();  // 🔹 taille choisie
=======
            $table->string('city');
            $table->integer('quantity')->default(1);
>>>>>>> dbd077b (first commit Patesserie)
            $table->string('payment_method')->default('cash');
            $table->decimal('total_price', 10, 2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
