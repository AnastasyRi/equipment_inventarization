<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListOfEquipment extends Model
{
    use HasFactory;
    
    protected $table = 'list_of_equipments';
    protected $primaryKey = 'id_equipment';
    
    protected $fillable = [
        'type_id', 'inventory_number', 'plomb_number', 
        'serial_number', 'cabinet', 'comment', 'user_id'
    ];

    public function type()
    {
        return $this->belongsTo(EquipmentType::class, 'type_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function inventarization()
    {
        return $this->hasOne(Inventarization::class, 'eq_id', 'id_equipment');
    }
}