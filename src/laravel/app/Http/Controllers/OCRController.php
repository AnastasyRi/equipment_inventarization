<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;

class OCRController extends Controller
{
    public function showForm()
    {
        return view('ocr.upload');
    }
    
    public function recognize(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120',
        ]);
        
        $image = $request->file('image');
        $path = $image->store('temp', 'public');
        $fullPath = storage_path('app/public/' . $path);
        
        // Распознаём текст
        $text = (new TesseractOCR($fullPath))
            ->lang('rus', 'eng')
            ->run();
        
        // Ищем инвентарный и серийный номера
        $inventoryNumber = $this->findInventoryNumber($text);
        $serialNumber = $this->findSerialNumber($text);
        
        // Удаляем временный файл
        @unlink($fullPath);
        
        return view('ocr.result', compact('text', 'inventoryNumber', 'serialNumber'));
    }
    
    private function findInventoryNumber($text)
    {
        $patterns = [
            '/ИНВ[-\s]?\d{4,10}/i',
            '/Инвентарный номер[:\s]*(\d{4,10})/i',
            '/№\s?(\d{5,10})/',
            '/[A-Z0-9]{6,12}/',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return $matches[0] ?? $matches[1] ?? $matches[0];
            }
        }
        return 'Не найден';
    }
    
    private function findSerialNumber($text)
    {
        $patterns = [
            '/S\/N[:\s]*([A-Z0-9\-]{6,20})/i',
            '/Serial No[.:\s]*([A-Z0-9\-]{6,20})/i',
            '/Серийный номер[:\s]*([A-Z0-9\-]{6,20})/i',
            '/SN[:\s]*([A-Z0-9\-]{6,20})/i',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return $matches[1];
            }
        }
        return 'Не найден';
    }
}