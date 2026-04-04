<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Storelist_of_equipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;  // Разрешаем всем авторизованным
    }

    public function rules(): array
    {
        return [
            'type_id' => 'required|exists:equipment_types,id',
            'inventory_number' => 'required|string|unique:list_of_equipments,inventory_number',
            'plomb_number' => 'nullable|string|unique:list_of_equipments,plomb_number',
            'serial_number' => 'nullable|string|unique:list_of_equipments,serial_number',
            'cabinet' => 'nullable|string|max:20',
            'comment' => 'nullable|string',
        ];
    }
}