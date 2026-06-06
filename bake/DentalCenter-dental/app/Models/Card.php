<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'due_date' => 'date',
        'position' => 'integer',
    ];

    public static $rules = [
        'title' => 'required|string|max:150',
        'list_column_id' => 'required|integer|exists:list_columns,id',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
        'position' => 'nullable|integer|min:0',
        'assigned_to' => 'nullable|integer|exists:users,id',
    ];

    public function listColumn()
    {
        return $this->belongsTo(ListColumn::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
