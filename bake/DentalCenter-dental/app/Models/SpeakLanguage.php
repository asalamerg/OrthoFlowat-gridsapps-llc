<?php

namespace App\Models;

use App\Models\EBook\Student;
use Astrotomic\Translatable\Contracts\Translatable as TranslatableContract;
use Astrotomic\Translatable\Translatable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Tags\HasTags;
use Overtrue\LaravelFavorite\Traits\Favoriteable;

class SpeakLanguage extends Model implements TranslatableContract
{
    use HasFactory, Translatable, SoftDeletes;
    use HasTags;
    use Favoriteable;

    public $translationModel = SpeakLanguageTranslation::class;
    protected $with = ['translations'];
    protected $table = 'speak_languages';
    public $guarded = [];
    protected $translatedAttributes = ['title', 'gallery', 'features', 'speak_list', 'short_description', 'description', 'meta_keywords', 'meta_description'];
//    protected $fillable = ['is_translatable','views','image','order', 'status', 'publish_date', 'category_id'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
        'status' => 'boolean',
    ];
    public static $rules = [
        'title' => 'required|string',
        'main_lesson_id' => 'required',
//        'image' => 'required|string',
        'order' => 'required',
        'publish_date' => 'required|date_format:Y-m-d',
        'status' => 'required',
    ];

    public function main_lesson()
    {
        return $this->belongsTo(MainLesson::class, 'main_lesson_id');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class,'lesson_student','lesson_id');
    }

    // get blogs where status == true
    public function scopeStatus($q)
    {
        return $q->where('status', true);
    }
    // get image attribute
    // get image attribute
    public function getImageAttribute($value)
    {
        return $value ? $value : null;
    }

    public function getStatus()
    {
        return $this->status == 1 ? 'Enabled' : 'Not Enabled';
    }

    public function nextLessons($count = 5)
    {
        return self::where('main_lesson_id', $this->main_lesson_id)
            ->where('id', '>', $this->id)
            ->take($count)
            ->get();
    }

    public function previousLessons($count = 5)
    {
        return self::where('main_lesson_id', $this->main_lesson_id)
            ->where('id', '<', $this->id)
            ->take($count)
            ->get();
    }


    public function favoriters(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            config('auth.providers.students.model'),
            config('favorite.favorites_table'),
            'favoriteable_id',
            config('favorite.user_foreign_key')
        )
            ->where('favoriteable_type', $this->getMorphClass());
    }

    public function hasBeenFavoritedBy(\Illuminate\Database\Eloquent\Model $user): bool
    {
        if (\is_a($user, config('auth.providers.students.model'))) {
            if ($this->relationLoaded('favoriters')) {
                return $this->favoriters->contains($user);
            }

            return ($this->relationLoaded('favorites') ? $this->favorites : $this->favorites())
                    ->where(\config('favorite.user_foreign_key'), $user->getKey())->count() > 0;
        }

        return false;
    }


}
