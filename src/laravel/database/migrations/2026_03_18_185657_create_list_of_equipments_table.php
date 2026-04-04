<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('list_of_equipments', function (Blueprint $table) {
        
            $table->id('id_equipment');
            
            // внш ключ тип оборудования
            $table->unsignedBigInteger('type_id')->nullable();
            
            // инвент ном
            $table->string('inventory_number', 50)
                ->unique()
                ->comment('Инвентарный номер');
            
            // пломба
            $table->string('plomb_number', 50)
                ->nullable()
                ->unique()
                ->comment('Номер пломбы');
            
            // сер номер
            $table->string('serial_number', 100)
                ->nullable()
                ->unique()
                ->comment('Серийный номер');
            
            // каб
            $table->string('cabinet', 20)
                ->nullable()
                ->comment('Номер кабинета');
            
            // комм
            $table->text('comment')
                ->nullable()
                ->comment('Примечание');
            
            // внеш ключ пользователь
            $table->unsignedBigInteger('user_id')->nullable();
            
            // created_at и updated_at
            $table->timestamps();
            
            // всяки индексы
            $table->index('type_id');
            $table->index('cabinet');
            $table->index('user_id');
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('list_of_equipments');
    }
};