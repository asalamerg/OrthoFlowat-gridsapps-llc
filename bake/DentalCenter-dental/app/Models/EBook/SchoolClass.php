<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'school_classes';
    protected $fillable = ['title', 'description', 'level_id', 'is_active'];
    public static $rules = [
        'title' => 'required|string',
        'level_id' => 'required|exists:levels,id',
        'is_active' => 'required',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
