<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
   
    Schema::table('actual_equipment', function (Blueprint $table) {
        $table->foreign('id_user')
              ->references('id')
              ->on('users')
              ->onDelete('set null');
    });
    
 
    Schema::table('inventarization', function (Blueprint $table) {
        $table->foreign('actual_eq_id')
              ->references('id_actual_equipment')
              ->on('actual_equipment')
              ->onDelete('cascade');
              
        $table->foreign('eq_id')
              ->references('id_equipment')
              ->on('list_of_equipments')
              ->onDelete('cascade');
              
        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('set null');
    });
}

public function down(): void
{
    Schema::table('inventarization', function (Blueprint $table) {
        $table->dropForeign(['actual_eq_id']);
        $table->dropForeign(['eq_id']);
        $table->dropForeign(['user_id']);
    });
    
    Schema::table('actual_equipment', function (Blueprint $table) {
        $table->dropForeign(['id_user']);
    });
}
};
