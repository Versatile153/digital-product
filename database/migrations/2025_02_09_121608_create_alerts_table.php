<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAlertsTable extends Migration
{
    public function up()
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('state'); // state (string type for the name of the state)
            $table->decimal('amount', 10, 2); // amount (decimal with two decimal points)
            $table->string('name'); // Nigerian name
            $table->integer('time')->default(rand(1, 20)); // time (random integer between 1 and 20)
            $table->timestamps(); // created_at and updated_at timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('alerts');
    }
}
