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
    Schema::create('actual_equipment', function (Blueprint $table) {
        $table->id('id_actual_equipment');      
        
        $table->string('actual_inventory_number', 50)
              ->unique()
              ->comment('Фактический инвентарный номер');
              
        $table->string('actual_plomb_number', 50)
              ->nullable()
              ->comment('Фактический номер пломбы');
              
        $table->string('actual_serial_number', 100)
              ->nullable()
              ->comment('Фактический серийный номер');
              
        $table->string('cabinet', 20)
              ->nullable()
              ->comment('Кабинет');
              
        $table->date('date')
              ->nullable()
              ->comment('Дата проверки');
              
        $table->text('comment')
              ->nullable()
              ->comment('Комментарий');
              
        $table->unsignedBigInteger('id_user')
              ->nullable()
              ->comment('Кто проверил');
              
        $table->timestamps();
        
        // внш ключ
        $table->index('id_user');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actual_equipment');
    }
};
