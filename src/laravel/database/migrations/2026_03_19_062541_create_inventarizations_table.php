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
    Schema::create('inventarization', function (Blueprint $table) {
        $table->id();
        
        $table->enum('match_inventory_number', ['match', 'mismatch', 'none'])
              ->default('none')
              ->comment('Совпадает инвентарный номер?');
              
        $table->enum('match_plomb_number', ['match', 'mismatch', 'none'])
              ->default('none')
              ->comment('Совпадает номер пломбы?');
              
        $table->enum('match_serial_number', ['match', 'mismatch', 'none'])
              ->default('none')
              ->comment('Совпадает серийный номер?');
              
        $table->enum('match_cabinet', ['match', 'mismatch', 'none'])
              ->default('none')
              ->comment('Совпадает кабинет?');
   
        $table->unsignedBigInteger('actual_eq_id')
              ->nullable()                    
              ->comment('ID из actual_equipment');
              
        $table->unsignedBigInteger('eq_id')
              ->comment('ID из list_of_equipments');
              
        $table->unsignedBigInteger('user_id')
              ->nullable()
              ->comment('Кто проводил');
        
        $table->text('comment')
              ->nullable()
              ->comment('Комментарий');
              
        $table->timestamp('time')
              ->useCurrent()
              ->comment('Время проведения');
              
        $table->timestamps();
        
        $table->index('actual_eq_id');
        $table->index('eq_id');
        $table->index('user_id');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarizations');
    }
};
