<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'content', 'organizer', 'venue', 'venue_location', 'meta_keywords', 'meta_description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    public static $rules = [
        'image' => 'required',
        'event_category_id' => 'required|exists:event_categories,id',
        'date' => 'required|date',
        'time' => 'required',
        'ticket_cost' => 'required',
        'available_ticket_num' => 'required',
        'organizer_email' => 'required|email',
        'organizer_phone' => 'required',
        'organizer_website' => 'required',
        'venue_phone' => 'required',
        'title' => 'required|string',
        'content' => 'required|string',
        'organizer' => 'required',
        'venue' => 'required',
        'venue_location' => 'required',
    ];

    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }


    public function category()
    {
        return $this->belongsTo('App\Models\EventCategory', 'event_category_id');
    }

    public function getPhotoAttribute()
    {
        return asset('public/uploads/events/' . $this->image);
    }
}
