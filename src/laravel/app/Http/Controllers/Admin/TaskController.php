<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryTask;
use App\Models\ListOfEquipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = InventoryTask::with(['assignedBy', 'assignedTo', 'items'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('admin.tasks.index', compact('tasks'));
    }
    
    public function create()
    {
        $workers = User::where('role', 'worker')->orderBy('name')->get();
        
        // Оборудование, сгруппированное по этажам
        $equipments = ListOfEquipment::with('type')
            ->orderBy('floor')
            ->orderBy('cabinet')
            ->get();
        
        $groupedByFloor = $equipments->groupBy('floor');
        
        return view('admin.tasks.create', compact('workers', 'groupedByFloor'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'deadline' => 'required|date',
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'exists:list_of_equipments,id_equipment',
        ]);
        
        DB::beginTransaction();
        
        try {
            // Создаём задание
            $task = InventoryTask::create([
                'assigned_by' => Auth::id(),
                'assigned_to' => $request->assigned_to,
                'deadline' => $request->deadline,
                'status' => 'pending',
            ]);
            
            // Добавляем оборудование в задание
            foreach ($request->equipment_ids as $equipmentId) {
                $task->items()->create([
                    'equipment_id' => $equipmentId,
                    'status' => 'pending',
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('admin.tasks.index')
                ->with('success', 'Задание создано!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ошибка: ' . $e->getMessage());
        }
    }
    
    public function show($id)
    {
        $task = InventoryTask::with(['assignedBy', 'assignedTo', 'items.equipment.type'])
            ->findOrFail($id);
        
        return view('admin.tasks.show', compact('task'));
    }
    
    public function destroy($id)
    {
        $task = InventoryTask::findOrFail($id);
        $task->delete();
        
        return redirect()->route('admin.tasks.index')
            ->with('success', 'Задание удалено');
    }
}