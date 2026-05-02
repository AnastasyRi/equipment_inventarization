<?php

namespace App\Helpers;

class FloorHelper
{
    /**
     * Определить этаж по номеру кабинета
     */
    public static function getFloor($cabinet)
    {
        if (empty($cabinet)) {
            return null;
        }
        
        // Убираем всё, кроме цифр
        $cabinet = preg_replace('/[^0-9]/', '', (string)$cabinet);
        
        if (strlen($cabinet) == 3) {
            return (int)substr($cabinet, 0, 1);  // 101 → 1
        }
        
        if (strlen($cabinet) == 4) {
            return (int)substr($cabinet, 0, 2);  // 1403 → 14
        }
        
        return null;
    }
    
    /**
     * Получить список уникальных этажей для набора кабинетов
     */
    public static function getUniqueFloors($cabinets)
    {
        $floors = [];
        foreach ($cabinets as $cabinet) {
            $floor = self::getFloor($cabinet);
            if ($floor && !in_array($floor, $floors)) {
                $floors[] = $floor;
            }
        }
        sort($floors);
        return $floors;
    }
}