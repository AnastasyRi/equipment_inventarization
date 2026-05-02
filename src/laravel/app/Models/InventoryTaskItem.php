<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTaskItem extends Model
{
    protected $fillable = [
        'task_id', 'equipment_id', 'status', 'worker_comment', 'verified_at'
    ];
    
    protected $casts = [
        'verified_at' => 'datetime',
    ];
    
    public function task()
    {
        return $this->belongsTo(InventoryTask::class, 'task_id');
    }
    
    public function equipment()
    {
        return $this->belongsTo(ListOfEquipment::class, 'equipment_id', 'id_equipment');
    }
    
    public function scanResults()
    {
        return $this->hasMany(ScanResult::class, 'task_item_id');
    }
}