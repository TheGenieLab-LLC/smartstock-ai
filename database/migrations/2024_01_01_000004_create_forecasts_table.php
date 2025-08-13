<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->date('forecast_date');
            $table->integer('predicted_quantity');
            $table->integer('confidence_lower');
            $table->integer('confidence_upper');
            $table->string('model_used');
            $table->decimal('accuracy_score', 5, 2)->nullable();
            $table->timestamps();

            $table->unique(['shop_id', 'product_id', 'forecast_date']);
            $table->index(['forecast_date', 'shop_id']);
        });
    }

    public function down() {
        Schema::dropIfExists('forecasts');
    }
};
