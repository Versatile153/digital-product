<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->decimal('amount', 10, 2);
            $table->string('receipt')->nullable();
            $table->decimal('daily_earning', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->integer('duration')->default(5);
            $table->string('account_number');
            $table->string('bank_name');
            $table->string('request')->nullable();
            $table->string('packages')->nullable();
            $table->decimal('investment_amount', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('deposits');
    }
};

