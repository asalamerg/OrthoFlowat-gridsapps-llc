<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListColumn extends Model
{
    use HasFactory;
    protected $guarded = [];

    protected $casts = [
        'order' => 'integer',
        'created_at' => 'datetime',
    ];

    public static $rules = [
        'title' => 'required|string|max:150',
        'board_id' => 'required|integer|exists:boards,id',
        'position' => 'nullable|integer|min:0',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class)->orderBy('position');
    }
}
