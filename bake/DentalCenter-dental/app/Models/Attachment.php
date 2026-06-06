<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'created_at' => 'datetime',
    ];

    public static $rules = [
        'filename' => 'required|string|max:255',
        'path' => 'required|string',
        'card_id' => 'required|integer|exists:cards,id',
        'user_id' => 'required|integer|exists:users,id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}
