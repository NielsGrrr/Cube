<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('client', function (Blueprint $table) {
        $table->string('google_id')->nullable()->after('idclient');
        // On rend le mot de passe nullable car via Google on n'en a pas
        $table->string('motdepasse')->nullable()->change(); 
    });
}

public function down()
{
    Schema::table('client', function (Blueprint $table) {
        $table->dropColumn('google_id');
        $table->string('motdepasse')->nullable(false)->change();
    });
}
};
