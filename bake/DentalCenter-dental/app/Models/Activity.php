<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'activity_date' => 'datetime',
    ];

    public static $rules = [
        'activity_type' => 'required|in:call,email,meeting,task',
        'subject' => 'required|string|max:150',
        'description' => 'nullable|string',
        'activity_date' => 'required|date',
        'contact_id' => 'required|integer|exists:contacts,id',
        'employee_id' => 'required|integer|exists:employees,id',
        'result' => 'nullable|string',
        'status' => 'required|in:completed,pending,cancelled',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
