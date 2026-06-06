<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeptReview extends Model
{
    use HasFactory;
    protected $guarded = [];
    public static $rules = [
        'application_id' => 'required|exists:applications,id',
        'department' => 'required|string|max:255',
        'notes' => 'nullable|string',
        'status' => 'required|in:pending,approved,rejected,needs_completion',
    ];


    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
