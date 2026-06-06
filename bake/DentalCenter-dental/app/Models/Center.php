<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Center extends Model
{
    use HasFactory;

    protected $guarded = [];

    public static $rules = [
        'name' => 'required|string|max:255',
        'legal_form' => 'required|string|max:255', // شركة / جمعية / مركز
        'registration_no' => 'nullable|string|max:255',
        'tax_no' => 'nullable|string|max:255',
        'address' => 'nullable|string|max:500',
        'employees_count' => 'nullable|integer|min:0',
        'status' => 'required|in:pending,verified,rejected',
    ];
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function documents()
    {
        return $this->morphMany(Document::class, 'documentable');
    }
}
