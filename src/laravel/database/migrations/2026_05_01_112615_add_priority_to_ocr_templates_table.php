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
        Schema::table('ocr_templates', function (Blueprint $table) {
            $table->integer('priority')->default(0)->after('pattern');
        });
    }

    public function down()
    {
        Schema::table('ocr_templates', function (Blueprint $table) {
            $table->dropColumn('priority');
        });
    }
};
