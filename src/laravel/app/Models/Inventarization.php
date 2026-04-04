<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventarization extends Model
{
    protected $table = 'inventarization';
    
    protected $fillable = [
        'match_inventory_number', 'match_plomb_number', 
        'match_serial_number', 'match_cabinet', 'actual_eq_id', 
        'eq_id', 'user_id', 'comment', 'time'
    ];

    protected $casts = [
        'time' => 'datetime',
    ];

    public function actualEquipment()
    {
        return $this->belongsTo(ActualEquipment::class, 'actual_eq_id', 'id_actual_equipment');
    }

    public function listEquipment()
    {
        return $this->belongsTo(ListOfEquipment::class, 'eq_id', 'id_equipment');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getStatusColor()
    {
        if ($this->match_inventory_number !== 'match' ||
            $this->match_plomb_number !== 'match' ||
            $this->match_serial_number !== 'match' ||
            $this->match_cabinet !== 'match') {
            return 'red';
        }
        return 'green';
    }
}
