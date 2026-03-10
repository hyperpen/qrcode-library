<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'name',
        'course',
        'year',
    ];

    public function logs()
    {
        return $this->hasMany(Log::class, 'student_id', 'student_id');
    }

    public function latestLog()
    {
        return $this->hasOne(Log::class, 'student_id', 'student_id')->latestOfMany();
    }

    public function isCurrentlyInside(): bool
    {
        $latest = $this->latestLog;
        return $latest && $latest->type === 'IN';
    }
}
