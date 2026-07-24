<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'education',
        'programming_language',
        'status',
        'score',
        'test_date',
        'avatar',
    ];

    protected $casts = [
        'test_date' => 'date',
        'score' => 'integer',
    ];

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'registered' => 'Terdaftar',
            'tested' => 'Sudah Uji',
            'passed' => 'Kompeten',
            'failed' => 'Belum Kompeten',
            default => 'Draft',
        };
    }
}
