<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;
    protected $guarded = [];
    public static $rules = [
        'documentable_id' => 'required|integer',
        'documentable_type' => 'required|string|max:255',
        'name' => 'required|string|max:255',
        'file_path' => 'required|string|max:500',
        'mime_type' => 'required|string|max:100',
        'size' => 'required|integer|min:1',
        'status' => 'required|in:pending,approved,rejected',
    ];

    public function documentable()
    {
        return $this->morphTo();
    }
}
