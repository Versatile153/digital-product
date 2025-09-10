<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvestmentsTable extends Migration
{
    public function up()
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('package');
            $table->decimal('investment_amount', 15, 2);
            $table->decimal('daily_earning', 15, 2);
            $table->decimal('total', 15, 2)->default(0);
            $table->integer('duration'); // Duration in days
            $table->string('product_category');
            $table->string('product_name');
            $table->text('description');
            $table->string('status')->default('pending'); // e.g., pending, active, completed
            $table->timestamp('start_date')->nullable();
            $table->timestamp('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('investments');
    }
}