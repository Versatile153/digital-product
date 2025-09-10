<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('deposits', function (Blueprint $table) {
        $table->timestamp('withdrawal_requested_at')->nullable()->after('receipt');
    });
}

public function down()
{
    Schema::table('deposits', function (Blueprint $table) {
        $table->dropColumn('withdrawal_requested_at');
    });
}

};
