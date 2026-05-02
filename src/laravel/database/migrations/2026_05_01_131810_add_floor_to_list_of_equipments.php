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
        Schema::table('list_of_equipments', function (Blueprint $table) {
            $table->integer('floor')->nullable()->after('cabinet');
            $table->index('floor');
        });
    }

    public function down()
    {
        Schema::table('list_of_equipments', function (Blueprint $table) {
            $table->dropColumn('floor');
        });
    }
};
