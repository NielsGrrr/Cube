<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('client', function (Blueprint $table) {
        $table->string('two_factor_code')->nullable();
        $table->dateTime('two_factor_expires_at')->nullable();
    });
}

public function down()
{
    Schema::table('client', function (Blueprint $table) {
        $table->dropColumn(['two_factor_code', 'two_factor_expires_at']);
    });
}
};
