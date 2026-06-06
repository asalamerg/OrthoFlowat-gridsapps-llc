<?php

namespace App\Models\EBook;

use App\Casts\Json;
use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageSection extends Model
{
    use HasFactory, Translatable, SoftDeletes;

    protected $guarded = [];
    protected $with = ['translations'];
    protected $translatedAttributes = ['title', 'description', 'speak_list'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'page_sections';

    public static $PAGE_SECTION_LAYOUT_LAYOUT_1 = 'layout_1';


    public static $PAGE_SECTION_TYPE_TEXT = 'text';
    public static $PAGE_SECTION_TYPE_IMAGE = 'image';
    public static $PAGE_SECTION_TYPE_IMAGE_WITH_TEXT = 'image_with_text';
    public static $PAGE_SECTION_TYPE_VIDEO = 'video';
    public static $PAGE_SECTION_TYPE_AUDIO = 'audio';
    public static $PAGE_SECTION_TYPE_ACTIVITY = 'activity';
    public static $PAGE_SECTION_TYPE_GAME = 'game';
    public static $PAGE_SECTION_TYPE_IFRAME = 'iframe';
    public static $PAGE_SECTION_TYPE_QUIZ = 'quiz';
    public static $PAGE_SECTION_TYPE_BIG_IMAGE_WITH_AUDIO = 'big_image_with_audio';
    public static $PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO = 'big_image_with_video';

    public static $PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO = 'big_image_with_video_audio';
    public static $PAGE_SECTION_TYPE_LIST_TEXT_AUDIO_VIDEO = 'list_text_audio_video';

    public static $PAGE_SECTION_TYPE_BIG_IMAGE_WITH_ACTIVITY = 'big_image_with_activity';
    public static $PAGE_SECTION_TYPE_SPEAK_LANGUAGE_ACTIVITY = 'speak_language_activity';
    public static $rules = [
        'title' => 'required',
        'type' => 'required|in:text,image,image_with_text,video,audio,activity,game,iframe,quiz,big_image_with_audio,big_image_with_video,big_image_with_activity,speak_language_activity,big_image_with_video_audio,list_text_audio_video',
        'layout' => 'required',
        'quiz_id' => 'exists:quizzes,id',
        'book_page_id' => 'required|exists:book_pages,id',
    ];

    public function book_page()
    {
        return $this->belongsTo(BookPage::class, 'book_page_id');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public static function getAllLayouts()
    {
        return [
            self::$PAGE_SECTION_LAYOUT_LAYOUT_1 => trans('EBook/page_sections.layout_1'),

        ];
    }

    public static function getImageDirection()
    {
        return [
            'top' => 'Top',
            'left' => 'Left',
            'right' => 'Right',
            'bottom' => 'Bottom',

        ];
    }

    public static function getAllTypes()
    {
        return [
            [
                'key' => self::$PAGE_SECTION_TYPE_TEXT,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_TEXT),
                'icon' => 'fas fa-file-alt'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_IMAGE,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_IMAGE),
                'icon' => 'fa fa-image'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_VIDEO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_VIDEO),
                'icon' => 'fab fa-youtube'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_IMAGE_WITH_TEXT,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_IMAGE_WITH_TEXT),
                'icon' => 'fa fa-images'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_AUDIO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_AUDIO),
                'icon' => 'fa fa-music'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_ACTIVITY,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_ACTIVITY),
                'icon' => 'fa fa-bolt'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_GAME,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_GAME),
                'icon' => 'fa fa-gamepad'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_IFRAME,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_IFRAME),
                'icon' => 'fa fa-code'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_QUIZ,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_QUIZ),
                'icon' => 'fa fa-question-circle'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_AUDIO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_AUDIO),
                'icon' => 'fa fa-images'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO),
                'icon' => 'fa fa-play'
            ],
                    
            [
                'key' => self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_VIDEO_AUDIO),
                'icon' => 'fa fa-play'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_ACTIVITY,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_BIG_IMAGE_WITH_ACTIVITY),
                'icon' => 'fa fa-bolt'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_SPEAK_LANGUAGE_ACTIVITY,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_SPEAK_LANGUAGE_ACTIVITY),
                'icon' => 'fa fa-bolt'
            ],
            [
                'key' => self::$PAGE_SECTION_TYPE_LIST_TEXT_AUDIO_VIDEO,
                'title' => trans('EBook/page_sections.type.' . self::$PAGE_SECTION_TYPE_LIST_TEXT_AUDIO_VIDEO),
                'icon' => 'fa fa-photo-video'
            ],


        ];
    }

    public function page()
    {
        return $this->belongsTo(BookPage::class, 'book_page_id');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }
}
