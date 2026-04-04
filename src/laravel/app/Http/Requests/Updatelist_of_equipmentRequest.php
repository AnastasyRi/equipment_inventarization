<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Updatelist_of_equipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type_id' => 'sometimes|exists:equipment_types,id',
            'inventory_number' => 'sometimes|string|unique:list_of_equipments,inventory_number,' . $this->list_of_equipment,
            'plomb_number' => 'nullable|string|unique:list_of_equipments,plomb_number,' . $this->list_of_equipment,
            'serial_number' => 'nullable|string|unique:list_of_equipments,serial_number,' . $this->list_of_equipment,
            'cabinet' => 'nullable|string|max:20',
            'comment' => 'nullable|string',
        ];
    }
}