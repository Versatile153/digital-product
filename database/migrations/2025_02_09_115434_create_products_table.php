<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Name of the food item
            $table->decimal('price', 8, 2); // Price of the food item (up to 8 digits with 2 decimals)
            $table->integer('quantity'); // Quantity of the food item
            $table->string('image')->nullable(); // Image path for the food item, nullable in case no image is provided
            $table->timestamps(); // Timestamps for created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
