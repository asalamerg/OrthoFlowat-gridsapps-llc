<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Book extends Model
{
    use HasFactory, Translatable, SoftDeletes;

    protected $guarded = [];
    public static $BOOK_LAYOUT_LAYOUT_1 = 'layout_1';
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'books';
    public static $rules = [
        'title' => 'required|string',
        'direction' => 'required|in:rtl,ltr',
        'level_id' => 'required|exists:levels,id',
        'school_class_id' => 'required|exists:school_classes,id',
        'semester_id' => 'required|exists:semesters,id',
        'is_active' => 'required',
    ];


    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->deleted_by = Auth::id();
            $model->save();
        });
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id');
    }

    public function school_class()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function semester()
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'book_id');
    }
//
    public function ads()
    {
              return $this->hasMany(Unit::class, 'book_id');
//        return $this->hasMany(Ad::class, 'book_id');
    }


    public static function getAllLayouts()
    {
        return [
            self::$BOOK_LAYOUT_LAYOUT_1 =>__('EBook/books.layout.layout_1'),

        ];
    }


    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
