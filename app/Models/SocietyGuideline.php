<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocietyGuideline extends Model
{
    use HasFactory;

    protected $table = 'society_guidelines';

    protected $fillable = [
        'title',
        'content',
        'category',
    ];
}
