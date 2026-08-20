<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;

    protected $table = 'notices';

    protected $fillable = [
        'title',
        'content',
        'category',
        'created_by',
        'is_urgent',
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
    ];

  
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
