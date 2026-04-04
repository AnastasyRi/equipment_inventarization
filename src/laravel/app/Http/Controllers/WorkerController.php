<?php

namespace App\Http\Controllers;

use App\Models\ActualEquipment;
use App\Models\Inventarization;
use App\Models\ListOfEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkerController extends Controller
{
    public function inventory()
    {
        if (!auth()->check()) {
            return redirect('/login');
        }
        
        $inventarizations = Inventarization::with(['listEquipment.type', 'actualEquipment', 'user'])
            ->orderBy('time', 'desc')
            ->get();
        
        return view('worker.inventory', compact('inventarizations'));
    }

    public function updateComment(Request $request, $id)
    {
        $request->validate([
            'comment' => 'nullable|string',
        ]);

        $inventarization = Inventarization::findOrFail($id);
        $inventarization->update([
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Комментарий сохранен');
    }

    public function markMismatch(Request $request, $id)
    {
        $request->validate([
            'field' => 'required|in:inventory_number,plomb_number,serial_number,cabinet',
        ]);

        $inventarization = Inventarization::findOrFail($id);
        
        $fieldMap = [
            'inventory_number' => 'match_inventory_number',
            'plomb_number' => 'match_plomb_number',
            'serial_number' => 'match_serial_number',
            'cabinet' => 'match_cabinet',
        ];

        $dbField = $fieldMap[$request->field];
        $currentValue = $inventarization->$dbField;
        
        $newValue = ($currentValue === 'match') ? 'mismatch' : 'match';
        $inventarization->update([$dbField => $newValue]);

        return response()->json([
            'success' => true,
            'new_value' => $newValue,
        ]);
    }
}