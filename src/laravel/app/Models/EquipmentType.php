<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipmentType extends Model
{
    protected $table = 'equipment_types';
    protected $fillable = ['naming', 'type_name'];

    public function equipments()
    {
        return $this->hasMany(ListOfEquipment::class, 'type_id');
    }
}