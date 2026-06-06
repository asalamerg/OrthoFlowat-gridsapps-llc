<?php

namespace App\Models\EBook;


use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class BookPage extends Model
{
    use HasFactory, Translatable, SoftDeletes;

    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'book_pages';

    public static $rules = [
        'title' => 'required',
        'page_index' => 'required|min:1',
        'lesson_id' => 'required|exists:lessons,id',
        'is_active' => 'required',
    ];

    public function lesson()
    {

        return $this->belongsTo(Lesson::class, 'lesson_id');

    }
    public function page_sections()
    {
        return $this->hasMany(PageSection::class, 'book_page_id');
    }


    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->deleted_by = Auth::id();
            $model->save();
        });
//        static::creating(function ($model) {
//            $model->created_by = Auth::id();
//            $model->save();
//        });
//        static::updated(function ($model) {
//            $model->updated_by = Auth::id();
//            $model->save();
//        });
    }


    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
