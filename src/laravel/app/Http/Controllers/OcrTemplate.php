<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OcrTemplate extends Model
{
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
    
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}