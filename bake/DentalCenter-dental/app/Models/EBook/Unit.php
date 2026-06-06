<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Unit extends Model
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
    protected $table = 'units';
    public static $rules = [
        'title' => 'required|string',
        'book_id' => 'required|exists:books,id',
        'is_active' => 'required',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'unit_id');
    }
    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
