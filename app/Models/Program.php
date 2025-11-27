<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'description',
        'category',
        'type',
        'level',
        'duration',
        'rating',
        'price',
        'instructor',
        'instructor_company',
        'instructor_photo',
        'certification',
        'start_date',
        'end_date',
        'content',
        'learning_outcomes',
        'is_hardcoded',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'learning_outcomes' => 'array',
        'is_hardcoded' => 'boolean',
    ];
}
