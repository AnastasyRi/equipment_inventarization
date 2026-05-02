<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanResult extends Model
{
    protected $fillable = [
        'task_item_id', 'field', 'scanned_value', 'is_match'
    ];
    
    public function taskItem()
    {
        return $this->belongsTo(InventoryTaskItem::class, 'task_item_id');
    }
}