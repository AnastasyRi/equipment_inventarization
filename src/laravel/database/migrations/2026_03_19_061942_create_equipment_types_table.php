<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
   public function up(): void
{
    Schema::create('equipment_types', function (Blueprint $table) {
        $table->id();                         
        $table->string('naming', 100)           
              ->unique();
        $table->string('type_name', 50)         
              ->comment('Название');
        $table->timestamps();                   
    });
}

    public function down(): void
    {
        Schema::dropIfExists('equipment_types');
    }
};
