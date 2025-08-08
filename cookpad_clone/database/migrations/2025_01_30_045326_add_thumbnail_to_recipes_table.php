<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if(!Schema::hasTable('recipes')) {
            Schema::table('recipes', function (Blueprint $table) {
                $table -> string('thumbnail')->nullable()->after('protein');
            });
        }
    }

    public function down()
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
        });
    }
};
