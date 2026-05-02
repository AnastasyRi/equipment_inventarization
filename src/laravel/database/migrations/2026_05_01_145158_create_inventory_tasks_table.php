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
    Schema::create('inventory_tasks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('assigned_by')->constrained('users'); // админ
        $table->foreignId('assigned_to')->constrained('users'); // работник
        $table->date('deadline');
        $table->enum('status', ['pending', 'in_progress', 'completed', 'expired'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_tasks');
    }
};
