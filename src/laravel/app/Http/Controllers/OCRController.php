<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use thiagoalessio\TesseractOCR\TesseractOCR;
use App\Models\OcrTemplate;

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
            'type' => 'required|in:inventory,serial,seal',
        ]);
        
        $image = $request->file('image');
        $path = $image->store('temp', 'public');
        $fullPath = storage_path('app/public/' . $path);
        
        $type = $request->type;
        $text = '';
        $result = null;
        
        // Для пломбы используем специальный метод
        if ($type === 'seal') {
            $text = $this->recognizeSeal($fullPath);
        } else {
            $text = $this->recognizeWithRotations($fullPath);
        }
        
        // Ищем нужный номер в зависимости от типа (используя шаблоны из БД)
        switch ($type) {
            case 'inventory':
                $result = $this->findNumberByTemplates($text, 'inventory');
                if (!$result) {
                    $result = $this->findInventoryNumber($text);
                }
                break;
            case 'serial':
                $result = $this->findNumberByTemplates($text, 'serial');
                if (!$result) {
                    $result = $this->findSerialNumber($text);
                }
                break;
            case 'seal':
                $result = $this->findNumberByTemplates($text, 'seal');
                if (!$result) {
                    $result = $this->findSealNumber($text);
                }
                break;
        }
        
        // Удаляем временный файл
        @unlink($fullPath);
        
        return view('ocr.result', [
            'text' => $text,
            'result' => $result,
            'type' => $type,
        ]);
    }
    
    /**
     * Поиск по шаблонам из базы данных
     */
    /**
 * Поиск по шаблонам из базы данных с исправлением символов
 */
private function findNumberByTemplates($text, $type)
{
    try {
        $templates = OcrTemplate::where('type', $type)
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->get();
        
        $map = [
            '8' => 'R',
            '5' => 'S', 
            '0' => 'O',
            '1' => 'I',
            '6' => 'G',
            '4' => 'A',
            '2' => 'Z',
            '7' => 'T',
        ];
        
        foreach ($templates as $template) {
            // Сначала пробуем оригинальный текст
            if (preg_match($template->pattern, $text, $matches)) {
                return $this->cleanResult($matches);
            }
            
            // Генерируем варианты с заменой цифр на буквы
            $variants = $this->generateVariants($text, $map);
            foreach ($variants as $variant) {
                if (preg_match($template->pattern, $variant, $matches)) {
                    return $this->cleanResult($matches);
                }
            }
        }
    } catch (\Exception $e) {
        return null;
    }
    
    return null;
}

/**
 * Генерация вариантов текста с заменой цифр на буквы
 * (только для потенциальных начальных символов)
 */
    private function generateVariants($text, $map)
    {
        $variants = [$text];
        
        // Ищем последовательности букв/цифр, где первый символ может быть буквой
        if (preg_match_all('/\b([0-9][A-Z0-9]{3,})\b/', $text, $matches)) {
            foreach ($matches[1] as $word) {
                $firstChar = substr($word, 0, 1);
                if (isset($map[$firstChar])) {
                    $replaced = $map[$firstChar] . substr($word, 1);
                    $variants[] = str_replace($word, $replaced, $text);
                }
            }
        }
        
        return $variants;
    }

    /**
     * Очистка результата от лишних символов
     */
    private function cleanResult($matches)
    {
        $candidate = trim($matches[1] ?? $matches[0]);
        return preg_replace('/[^A-Z0-9]/i', '', $candidate);
    }
    
    /**
     * Распознавание с поворотами и предобработкой
     */
    private function recognizeWithRotations($imagePath)
    {
        $texts = [];
        
        $processedPath = $this->preprocessImage($imagePath);
        
        $angles = [0, 90, 180, 270];
        
        foreach ($angles as $angle) {
            try {
                $ocr = new TesseractOCR($processedPath);
                $ocr->lang('rus', 'eng');
                
                if ($angle > 0) {
                    $ocr->rotate($angle);
                }
                
                $ocr->psm(6);
                $ocr->dpi(300);
                
                $result = $ocr->run();
                
                if (!empty(trim($result))) {
                    $texts[] = $result;
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        @unlink($processedPath);
        
        usort($texts, function($a, $b) {
            return strlen($b) - strlen($a);
        });
        
        return !empty($texts) ? $texts[0] : '';
    }
    
    /**
     * Специальное распознавание для пломбы
     */
    private function recognizeSeal($imagePath)
    {
        $texts = [];
        
        $processedPath = $this->preprocessImage($imagePath);
        
        $modes = [6, 8, 7];
        
        foreach ($modes as $mode) {
            try {
                $ocr = new TesseractOCR($processedPath);
                $ocr->lang('rus', 'eng');
                $ocr->psm($mode);
                $ocr->dpi(400);
                
                $result = $ocr->run();
                
                if (!empty(trim($result))) {
                    $texts[] = $result;
                }
            } catch (\Exception $e) {
                continue;
            }
        }
        
        @unlink($processedPath);
        
        $fullText = implode(' ', $texts);
        
        if (empty(trim($fullText))) {
            try {
                $fullText = (new TesseractOCR($imagePath))
                    ->lang('rus', 'eng')
                    ->psm(8)
                    ->run();
            } catch (\Exception $e) {
                $fullText = '';
            }
        }
        
        return $fullText;
    }
    
    /**
     * Предобработка изображения (улучшение качества)
     */
    private function preprocessImage($imagePath)
    {
        $tempDir = storage_path('app/public/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }
        
        $processedPath = $tempDir . '/processed_' . uniqid() . '.png';
        
        $image = null;
        
        if (function_exists('imagecreatefrompng')) {
            $image = @imagecreatefrompng($imagePath);
        }
        if (!$image && function_exists('imagecreatefromjpeg')) {
            $image = @imagecreatefromjpeg($imagePath);
        }
        if (!$image && function_exists('imagecreatefromgif')) {
            $image = @imagecreatefromgif($imagePath);
        }
        
        if (!$image) {
            return $imagePath;
        }
        
        if (function_exists('imagefilter')) {
            imagefilter($image, IMG_FILTER_GRAYSCALE);
            imagefilter($image, IMG_FILTER_CONTRAST, -20);
            imagefilter($image, IMG_FILTER_BRIGHTNESS, 15);
        }
        
        if (function_exists('imagepng')) {
            imagepng($image, $processedPath, 9);
        } else {
            return $imagePath;
        }
        
        imagedestroy($image);
        
        return file_exists($processedPath) ? $processedPath : $imagePath;
    }
    
    /**
     * Поиск номера пломбы (статичные шаблоны - резервные)
     */
   private function findSealNumber($text)
{
    $map = [
        '8' => 'R', '5' => 'S', '0' => 'O', '1' => 'I',
        '6' => 'G', '4' => 'A', '2' => 'Z', '7' => 'T'
    ];
    
    // Сначала пробуем оригинальный текст
    $result = $this->searchSealInText($text);
    if ($result) return $result;
    
    // Пробуем с заменой первого символа
    $words = preg_split('/\s+/', $text);
    foreach ($words as $word) {
        if (strlen($word) >= 6 && preg_match('/^[0-9]/', $word)) {
            $firstChar = substr($word, 0, 1);
            if (isset($map[$firstChar])) {
                $fixedWord = $map[$firstChar] . substr($word, 1);
                $result = $this->searchSealInText($fixedWord);
                if ($result) return $result;
            }
        }
    }
    
    return null;
}

private function searchSealInText($text)
{
    $patterns = [
        '/ОПЕЧАТАНО[\s]*([A-Z0-9]{6,12})/i',
        '/\b([A-Z][0-9]{7})\b/i',        // Буква + 7 цифр
        '/\b([A-Z0-9]{8})\b/i',          // 8 символов
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $text, $matches)) {
            $candidate = $matches[1] ?? $matches[0];
            $candidate = preg_replace('/[^A-Z0-9]/i', '', $candidate);
            if (strlen($candidate) >= 6) {
                return $candidate;
            }
        }
    }
    return null;
}
    /**
     * Поиск инвентарного номера (статичные шаблоны - резервные)
     */
    private function findInventoryNumber($text)
    {
        $patterns = [
            '/LOC[A-Z0-9]{9,12}/i',
            '/ИНВ[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/Инвентарный[\s]*номер[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/№[\s]*([A-Z0-9]{6,20})/i',
            '/\b(\d{7})\b/i',
            '/\b(\d{12})\b/i',
            '/\b([A-Z0-9]{8,16})\b/i',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $candidate = $matches[1] ?? $matches[0];
                $candidate = preg_replace('/[^A-Z0-9]/i', '', $candidate);
                if (strlen($candidate) >= 6) {
                    return $candidate;
                }
            }
        }
        return null;
    }
    
    /**
     * Поиск серийного номера (статичные шаблоны - резервные)
     */
    private function findSerialNumber($text)
    {
        $patterns = [
            '/S\/N[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/SN[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/Serial No[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/Serial Number[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/Серийный[\s]*номер[\s]*[:\-]?[\s]*([A-Z0-9]{6,20})/i',
            '/([A-Z]{2,}[\-]?\d{4,}[A-Z]{0,3})/i',
            '/([A-Z0-9]{8,20})/i',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $candidate = $matches[1] ?? $matches[0];
                $candidate = preg_replace('/[^A-Z0-9]/i', '', $candidate);
                if (strlen($candidate) >= 6) {
                    return $candidate;
                }
            }
        }
        return null;
    }


    /**
 * Исправление частых ошибок OCR (когда буква распознаётся как цифра)
 */
private function fixCommonOcrErrors($text)
{
    $fixes = [
        '8' => 'R',   // 8 вместо R
        '5' => 'S',   // 5 вместо S
        '0' => 'O',   // 0 вместо O
        '1' => 'I',   // 1 вместо I
        '6' => 'G',   // 6 вместо G
        '4' => 'A',   // 4 вместо A (редко)
        '2' => 'Z',   // 2 вместо Z
        '7' => 'T',   // 7 вместо T
    ];
    
    $fixedText = $text;
    foreach ($fixes as $wrong => $correct) {
        // Заменяем только когда буква ожидается в начале слова или после пробела
        $fixedText = preg_replace('/(^|\s)(' . $wrong . ')/i', '$1' . $correct, $fixedText);
        $fixedText = preg_replace('/(^|\s)(' . $wrong . ')([A-Z0-9]{6,})/i', '$1' . $correct . '$3', $fixedText);
    }
    
    return $fixedText;
}
}

