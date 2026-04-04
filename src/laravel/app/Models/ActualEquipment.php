<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActualEquipment extends Model
{
    protected $table = 'actual_equipment';
    protected $primaryKey = 'id_actual_equipment';
    
    protected $fillable = [
        'actual_inventory_number', 'actual_plomb_number', 
        'actual_serial_number', 'cabinet', 'date', 'comment', 'id_user'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function inventarization()
    {
        return $this->hasOne(Inventarization::class, 'actual_eq_id', 'id_actual_equipment');
    }
}