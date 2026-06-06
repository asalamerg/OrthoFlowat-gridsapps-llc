<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'cities';
    protected $fillable = ['title', 'description', 'country_id', 'is_active'];
    public static $rules = [
        'title' => 'required|string',
        'country_id' => 'required|exists:countries,id',
        'is_active' => 'required',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

}
