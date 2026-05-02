<?php

namespace App\Http\Controllers;

use App\Models\EquipmentType;
use App\Models\ListOfEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function equipmentTypes()
    {
        $types = EquipmentType::orderBy('type_name')->get();
        return view('admin.equipment-types', compact('types'));

        if (!auth()->check()) {
        return redirect('/login');
    }
    
    if (auth()->user()->role !== 'admin') {
        abort(403, 'Доступ запрещен');
    }
    
    $types = EquipmentType::orderBy('type_name')->get();
    return view('admin.equipment-types', compact('types'));
    }

    public function storeEquipmentType(Request $request)
    {
        $request->validate([
            'naming' => 'required|string|unique:equipment_types,naming',
            'type_name' => 'required|in:computer,monitor,printer,scanner',
        ]);

        EquipmentType::create($request->all());
        return redirect()->back()->with('success', 'Тип оборудования добавлен');
    }

    public function deleteEquipmentType($id)
    {
        $type = EquipmentType::findOrFail($id);
        $type->delete();
        return redirect()->back()->with('success', 'Тип оборудования удален');
    }

    public function listOfEquipments()
{
    $equipments = DB::table('list_of_equipments')
        ->leftJoin('equipment_types', 'list_of_equipments.type_id', '=', 'equipment_types.id')
        ->leftJoin('users', 'list_of_equipments.user_id', '=', 'users.id')
        ->select(
            'list_of_equipments.*',  // сюда входит поле floor
            'equipment_types.naming as type_naming',
            'equipment_types.type_name',
            'users.name as user_name'
        )
        ->orderBy('list_of_equipments.floor')
        ->orderBy('list_of_equipments.cabinet')
        ->get();
    
    $types = EquipmentType::all();
    
    return view('admin.list-of-equipments', compact('equipments', 'types'));
}
   public function storeEquipment(Request $request)
{
    $request->validate([
        'type_id' => 'required|exists:equipment_types,id',
        'inventory_number' => 'required|string|unique:list_of_equipments,inventory_number',
        'model' => 'nullable|string|max:255',
        'plomb_number' => 'nullable|string|unique:list_of_equipments,plomb_number',
        'serial_number' => 'nullable|string|unique:list_of_equipments,serial_number',
        'cabinet' => 'nullable|string|max:20',
        'comment' => 'nullable|string',
    ]);

    // Этаж рассчитается автоматически в модели
    ListOfEquipment::create([
        'type_id' => $request->type_id,
        'model' => $request->model,
        'inventory_number' => $request->inventory_number,
        'plomb_number' => $request->plomb_number,
        'serial_number' => $request->serial_number,
        'cabinet' => $request->cabinet,
        'comment' => $request->comment,
        'user_id' => auth()->id(),
    ]);

    return redirect()->back()->with('success', 'Оборудование добавлено');
}

    public function deleteEquipment($id)
    {
        $equipment = ListOfEquipment::findOrFail($id);
        $equipment->delete();
        return redirect()->back()->with('success', 'Оборудование удалено');
    }
}
