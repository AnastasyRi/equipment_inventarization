<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcrTemplate extends Model
{
    public $timestamps = false;  // ← ДОБАВИТЬ ЭТУ СТРОКУ
    
    protected $table = 'ocr_templates';
    
    protected $fillable = [
        'type',
        'name',
        'pattern',
        'description',
        'priority',
        'is_active',
        'created_by'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];
}