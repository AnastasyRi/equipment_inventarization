<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OcrTemplate;

class OcrTemplateController extends Controller
{
    public function index()
    {
        $templates = OcrTemplate::all();
        return view('admin.ocr-templates', compact('templates'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:seal,inventory,serial',
            'pattern' => 'required|string',
            'priority' => 'integer|nullable',
        ]);
        
        OcrTemplate::create([
            'name' => $request->name,
            'type' => $request->type,
            'pattern' => $request->pattern,
            'priority' => $request->priority ?? 0,
            'is_active' => true,
        ]);
        
        return redirect()->back()->with('success', 'Шаблон добавлен');
    }
    
    public function destroy($id)
    {
        $template = OcrTemplate::findOrFail($id);
        $template->delete();
        return redirect()->back()->with('success', 'Шаблон удален');
    }
}