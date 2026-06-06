<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory,Translatable,SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at','updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'is_active' => 'boolean',
    ];
    protected $table = 'lessons';
    public static $rules = [
        'title' => 'required|string',
        'unit_id' => 'required|exists:units,id',
        'is_active' => 'required',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function pages()
    {
        return $this->hasMany(BookPage::class, 'lesson_id');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
