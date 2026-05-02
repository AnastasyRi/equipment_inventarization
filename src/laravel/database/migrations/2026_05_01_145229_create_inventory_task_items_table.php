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
    Schema::create('inventory_task_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('task_id')->constrained('inventory_tasks')->onDelete('cascade');
        $table->foreignId('equipment_id')->constrained('list_of_equipments')->onDelete('cascade');
        $table->enum('status', ['pending', 'verified', 'mismatch', 'skipped'])->default('pending');
        $table->text('worker_comment')->nullable();
        $table->timestamp('verified_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_task_items');
    }
};
