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
        'type_id', 'model', 'inventory_number', 'plomb_number', 
        'serial_number', 'cabinet', 'floor', 'comment', 'user_id'
    ];
    
    // Автоматический расчёт этажа при сохранении
    protected static function booted()
    {
        static::saving(function ($equipment) {
            if ($equipment->cabinet) {
                $equipment->floor = self::getFloorFromCabinet($equipment->cabinet);
            }
        });
    }
    
    public static function getFloorFromCabinet($cabinet)
    {
        if (empty($cabinet)) {
            return null;
        }
        
        $cabinet = preg_replace('/[^0-9]/', '', (string)$cabinet);
        
        if (strlen($cabinet) == 3) {
            return (int)substr($cabinet, 0, 1);
        }
        
        if (strlen($cabinet) == 4) {
            return (int)substr($cabinet, 0, 2);
        }
        
        return null;
    }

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