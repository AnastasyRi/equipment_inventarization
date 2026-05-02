<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTask extends Model
{
    protected $fillable = [
        'assigned_by', 'assigned_to', 'deadline', 'status'
    ];
    
    protected $casts = [
        'deadline' => 'date',
    ];
    
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
    
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    
    public function items()
    {
        return $this->hasMany(InventoryTaskItem::class, 'task_id');
    }
    
    public function getProgressAttribute()
    {
        $total = $this->items()->count();
        $completed = $this->items()->where('status', 'verified')->count();
        return $total > 0 ? round(($completed / $total) * 100) : 0;
    }
}