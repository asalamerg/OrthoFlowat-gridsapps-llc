<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'expected_close' => 'date',
        'value' => 'decimal:2',
    ];

    public static $rules = [
        'title' => 'required|string|max:150',
        'contact_id' => 'required|integer|exists:contacts,id',
        'value' => 'required|numeric',
        'stage' => 'required|in:lead,qualified,proposal,won,lost',
        'expected_close' => 'nullable|date',
        'assigned_to' => 'required|integer|exists:employees,id',
        'notes' => 'nullable|string',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }
}
