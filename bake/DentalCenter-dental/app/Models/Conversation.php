<?php

namespace App\Models;

use App\Models\EBook\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;
    protected $fillable = ['student_id'];

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
