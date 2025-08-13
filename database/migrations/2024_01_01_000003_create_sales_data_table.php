<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('sales_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->bigInteger('variant_id')->nullable();
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->date('sale_date');
            $table->bigInteger('order_id');
            $table->timestamps();

            $table->index(['shop_id', 'product_id', 'sale_date']);
            $table->index(['sale_date', 'shop_id']);
        });
    }

    public function down() {
        Schema::dropIfExists('sales_data');
    }
};
