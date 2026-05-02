<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('scan_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_item_id')->constrained('inventory_task_items')->onDelete('cascade');
            $table->enum('field', ['inventory_number', 'serial_number', 'plomb_number']);
            $table->string('scanned_value')->nullable();
            $table->boolean('is_match')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('scan_results');
    }
};