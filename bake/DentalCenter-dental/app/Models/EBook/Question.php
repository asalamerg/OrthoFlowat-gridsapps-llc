<?php

namespace App\Models\EBook;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, Translatable, SoftDeletes;
    use \Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;

    protected $guarded = [];
    protected $with = ['translations', 'children'];
    protected $translatedAttributes = ['title', 'description'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_translatable' => 'boolean',
    ];
    protected $table = 'questions';
    public static $QUESTION_TYPE_TRUE_FALSE = 'true_false';
    public static $QUESTION_TYPE_GROUP_TRUE_FALSE = 'group_true_false';
    public static $QUESTION_TYPE_SINGLE_CHOICE = 'single_choice';
    public static $QUESTION_TYPE_GROUP_IMAGE_SINGLE_CHOICE = 'group_image_single_choice';
    public static $QUESTION_TYPE_GROUP_WORD_SINGLE_CHOICE = 'group_word_single_choice';
    public static $QUESTION_TYPE_GROUP_IMAGE_WORD_SINGLE_CHOICE = 'group_image_word_single_choice';
    public static $QUESTION_TYPE_GROUP_ROUNDED_SINGLE_CHOICE = 'group_rounded_single_choice';
    public static $QUESTION_TYPE_GROUP_RADIO_SINGLE_CHOICE = 'group_radio_single_choice';
    public static $QUESTION_TYPE_ODD_WORD = 'odd_word';
    public static $QUESTION_TYPE_GROUP_ODD_WORD = 'group_odd_word';
    public static $QUESTION_TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public static $QUESTION_TYPE_GROUP_MULTIPLE_CHOICE = 'group_multiple_choice';
    public static $QUESTION_TYPE_GROUP_MULTIPLE_CHOICE2 = 'group_multiple_choice2';
    public static $QUESTION_TYPE_MATCHING = 'matching';
    public static $QUESTION_TYPE_MATCHING_WITH_TWO_TITLES = 'matching_with_two_titles';
    public static $QUESTION_TYPE_MATCHING_WITH_TABLE_DRAGGING = 'matching_with_table_dragging';
    public static $QUESTION_TYPE_MATCHING_WITH_POSITION = 'matching_with_position';
    public static $QUESTION_TYPE_RANDOM_IMAGE_WITH_POSITION = 'random_image_with_position';
    public static $QUESTION_TYPE_IMAGE_MATCHING = 'image_matching';
    public static $QUESTION_TYPE_IMAGE_MATCHING_IMAGE = 'image_matching_image';
    public static $QUESTION_TYPE_IMAGE_ANSWERING = 'image_answering';
    public static $QUESTION_TYPE_ORDERING = 'ordering';
    public static $QUESTION_TYPE_PUZZLE_ORDERING = 'puzzle_ordering';
    public static $QUESTION_TYPE_GROUP_ORDERING = 'group_ordering';
    public static $QUESTION_TYPE_FILL_IN_THE_BLANK = 'fill_in_the_blank';
    public static $QUESTION_TYPE_FILL_IN_THE_BLANK_WITH_COLOR = 'fill_in_the_blank_with_color';
    public static $QUESTION_TYPE_GROUP_FILL_IN_BLANK = 'group_fill_in_blank';
    public static $QUESTION_TYPE_GROUP_RAW_FILL_IN_BLANK = 'group_raw_fill_in_blank';
    public static $QUESTION_TYPE_GROUP_ROUNDED_FILL_IN_BLANK = 'group_rounded_fill_in_blank';
    public static $QUESTION_TYPE_GROUP_FILL_IN_BLANK_IMAGE_ANSWER = 'group_fill_in_blank_image_answer';
    public static $QUESTION_TYPE_GROUP_FILL_IN_BLANK_COMPLETE_WORDS = 'group_fill_in_blank_complete_words';
    public static $QUESTION_TYPE_BIG_IMAGE_WITH_AUDIO = 'big_image_with_audio';
    public static $QUESTION_TYPE_BIG_IMAGE_WITH_VIDEO = 'big_image_with_video';
    public static $QUESTION_TYPE_OPEN_ENDED = 'open_ended';
    public static $QUESTION_TYPE_TRAIL = 'trail';
    public static $QUESTION_TYPE_GROUP_OPEN_ENDED = 'group_open_ended';
    public static $QUESTION_TYPE_SHORT_ANSWER = 'short_answer';
    public static $QUESTION_TYPE_GROUP_SHORT_ANSWER2 = 'group_short_answer_2';
    public static $QUESTION_TYPE_GROUP_SHORT_ANSWER = 'group_short_answer';
    public static $QUESTION_TYPE_SHORT_ANSWER_WITH_IMAGE = 'short_answer_with_image';
    public static $QUESTION_TYPE_ATTACHMENT_FILE = 'attachment_file';
    public static $QUESTION_TYPE_DRAWING = 'drawing';
    public static $QUESTION_TYPE_COLORING = 'coloring';
    public static $QUESTION_TYPE_GROUP_LETTERS_SHORT_ANSWER = 'group_letters_short_answer';
    public static $QUESTION_TYPE_GROUP_LIST_SINGLE_CHOICE = 'group_list_single_choice';
    public static $QUESTION_TYPE_GROUP_IMAGE_QUESTIONS = 'group_image_questions';
    public static $QUESTION_TYPE_GROUP_AUDIO_QUESTIONS = 'group_audio_questions';
    public static $QUESTION_TYPE_GROUP_VIDEO_QUESTIONS = 'group_video_questions';


    public static $QUESTION_CATEGORY_CREATING = 'creating';
    public static $QUESTION_CATEGORY_EVALUATING = 'evaluating';
    public static $QUESTION_CATEGORY_ANALYZING = 'analyzing';
    public static $QUESTION_CATEGORY_APPLYING = 'applying';
    public static $QUESTION_CATEGORY_UNDERSTANDING = 'understanding';
    public static $QUESTION_CATEGORY_REMEMBERING = 'remembering';

    public static $QUESTION_LEVEL_LEVEL_1 = 'level_1';
    public static $QUESTION_LEVEL_LEVEL_2 = 'level_2';
    public static $QUESTION_LEVEL_LEVEL_3 = 'level_3';

    public static $QUESTION_LEVEL_BEGINNER = 'beginner';
public static $QUESTION_LEVEL_INTERMEDIATE = 'intermediate';
public static $QUESTION_LEVEL_ADVANCED = 'advanced';
public static $QUESTION_LEVEL_EXPERT = 'expert';


    public static $QUESTION_TYPE_MATCHING_MULTIPLE_CHOICE = 'matching_multiple_choice';
    public static $QUESTION_TYPE_SIGN_DRAGGING = 'sign_dragging';
    public static $QUESTION_TYPE_COLUMNS_DRAGGING = 'columns_dragging';
    public static $QUESTION_TYPE_NUMBER_WORDS_DRAGGING = 'number_words_dragging';
    public static $QUESTION_TYPE_MATH_TABLE_DRAGGING = 'math_table_dragging';

    public static $QUESTION_TYPE_DRAG_IMAGES_ORDER = 'drag_images_order';
    public static $QUESTION_TYPE_PYRAMID_DRAGGING = 'pyramid_dragging';
    public static $QUESTION_TYPE_COVERED_NUMBER_DRAGGING = 'covered_number_dragging';
    public static $QUESTION_TYPE_MATH_CIRCLE_DRAGGING = 'math_circle_dragging';


    public static $QUESTION_TYPE_REELS_DRAGGING = 'reels_dragging';
    public static $QUESTION_TYPE_TABLE_DRAGGING = 'table_dragging';
    public static $QUESTION_TYPE_TABLE_DRAGGING_IMAGES = 'table_dragging_images';

    public static $QUESTION_TYPE_TRUE_DRAGGING = 'true_dragging';
    public static $QUESTION_TYPE_IMAGES_BOXES_DRAGGING = 'images_boxes_dragging';
    public static $QUESTION_TYPE_MATCH_ONE_IMAGE = 'match_one_image';
    public static $QUESTION_TYPE_SIMILAR_NUMBER_DRAGGING = 'similar_number_dragging';
    public static $QUESTION_TYPE_NUMBER_DRAGGING = 'number_dragging';




    public static $rules = [
        'title' => 'required',
        'question_type' => 'required',
        'question_category' => 'required',
        'is_active' => 'required',
    ];


    protected static function booted()
    {
        static::deleting(function (Question $question) {

            // Soft Delete: delete all descendants
            if (!$question->isForceDeleting()) {
                $question->descendants()->each(function ($child) {
                    $child->delete();
                });
            }

            // Force Delete: permanently delete all descendants (even trashed)
            if ($question->isForceDeleting()) {
                $question->descendants()->withTrashed()->each(function ($child) {
                    $child->forceDelete();
                });
            }
        });

        static::restoring(function (Question $question) {
            $question->descendants()->withTrashed()->each(function ($child) {
                $child->restore();
            });
        });
    }



    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'question_id');
    }

    public static function getAllTypes()
    {
        return [
            self::$QUESTION_TYPE_TRUE_FALSE => trans('EBook/questions.question_type.true_false'),
            self::$QUESTION_TYPE_OPEN_ENDED => trans('EBook/questions.question_type.open_ended'),
            self::$QUESTION_TYPE_TRAIL => trans('EBook/questions.question_type.trail'),
            self::$QUESTION_TYPE_SHORT_ANSWER => trans('EBook/questions.question_type.short_answer'),
            self::$QUESTION_TYPE_ATTACHMENT_FILE => trans('EBook/questions.question_type.attachment_file'),
            self::$QUESTION_TYPE_DRAWING => trans('EBook/questions.question_type.drawing'),
            self::$QUESTION_TYPE_COLORING => trans('EBook/questions.question_type.coloring'),
            self::$QUESTION_TYPE_SINGLE_CHOICE => trans('EBook/questions.question_type.single_choice'),
            self::$QUESTION_TYPE_ODD_WORD => trans('EBook/questions.question_type.odd_word'),
            self::$QUESTION_TYPE_MULTIPLE_CHOICE => trans('EBook/questions.question_type.multiple_choice'),
            self::$QUESTION_TYPE_MATCHING => trans('EBook/questions.question_type.matching'),
            self::$QUESTION_TYPE_MATCHING_WITH_TWO_TITLES => trans('EBook/questions.question_type.matching_with_two_titles'),
            self::$QUESTION_TYPE_MATCHING_WITH_TABLE_DRAGGING => trans('EBook/questions.question_type.matching_with_table_dragging'),
            self::$QUESTION_TYPE_MATCHING_WITH_POSITION => trans('EBook/questions.question_type.matching_with_position'),
            self::$QUESTION_TYPE_RANDOM_IMAGE_WITH_POSITION => trans('EBook/questions.question_type.random_image_with_position'),
            self::$QUESTION_TYPE_IMAGE_MATCHING => trans('EBook/questions.question_type.image_matching'),
            self::$QUESTION_TYPE_IMAGE_MATCHING_IMAGE => trans('EBook/questions.question_type.image_matching_image'),

            self::$QUESTION_TYPE_IMAGE_ANSWERING => trans('EBook/questions.question_type.image_answering'),
            self::$QUESTION_TYPE_ORDERING => trans('EBook/questions.question_type.ordering'),
            self::$QUESTION_TYPE_PUZZLE_ORDERING => trans('EBook/questions.question_type.puzzle_ordering'),
            self::$QUESTION_TYPE_FILL_IN_THE_BLANK => trans('EBook/questions.question_type.fill_in_the_blank'),
            self::$QUESTION_TYPE_FILL_IN_THE_BLANK_WITH_COLOR => trans('EBook/questions.question_type.fill_in_the_blank_with_color'),
            self::$QUESTION_TYPE_SHORT_ANSWER_WITH_IMAGE => trans('EBook/questions.question_type.short_answer_with_image'),
            self::$QUESTION_TYPE_BIG_IMAGE_WITH_AUDIO => trans('EBook/questions.question_type.big_image_with_audio'),
            self::$QUESTION_TYPE_BIG_IMAGE_WITH_VIDEO => trans('EBook/questions.question_type.big_image_with_video'),

            self::$QUESTION_TYPE_GROUP_TRUE_FALSE => trans('EBook/questions.question_type.group_true_false'),
            self::$QUESTION_TYPE_GROUP_IMAGE_SINGLE_CHOICE => trans('EBook/questions.question_type.group_image_single_choice'),
            self::$QUESTION_TYPE_GROUP_WORD_SINGLE_CHOICE => trans('EBook/questions.question_type.group_word_single_choice'),
            self::$QUESTION_TYPE_GROUP_IMAGE_WORD_SINGLE_CHOICE => trans('EBook/questions.question_type.group_image_word_single_choice'),
            self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE => trans('EBook/questions.question_type.group_multiple_choice'),
            self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE2 => trans('EBook/questions.question_type.group_multiple_choice2'),
            self::$QUESTION_TYPE_GROUP_ODD_WORD => trans('EBook/questions.question_type.group_odd_word'),
            self::$QUESTION_TYPE_GROUP_ROUNDED_SINGLE_CHOICE => trans('EBook/questions.question_type.group_rounded_single_choice'),
            self::$QUESTION_TYPE_GROUP_RADIO_SINGLE_CHOICE => trans('EBook/questions.question_type.group_radio_single_choice'),
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK => trans('EBook/questions.question_type.group_fill_in_blank'),
            self::$QUESTION_TYPE_GROUP_RAW_FILL_IN_BLANK => trans('EBook/questions.question_type.group_raw_fill_in_blank'),
            self::$QUESTION_TYPE_GROUP_ROUNDED_FILL_IN_BLANK => trans('EBook/questions.question_type.group_rounded_fill_in_blank'),
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_IMAGE_ANSWER => trans('EBook/questions.question_type.group_fill_in_blank_image_answer'),
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_COMPLETE_WORDS => trans('EBook/questions.question_type.group_fill_in_blank_complete_words'),
            self::$QUESTION_TYPE_GROUP_SHORT_ANSWER => trans('EBook/questions.question_type.group_short_answer'),
            self::$QUESTION_TYPE_GROUP_SHORT_ANSWER2 => trans('EBook/questions.question_type.group_short_answer2'),
            self::$QUESTION_TYPE_GROUP_OPEN_ENDED => trans('EBook/questions.question_type.group_open_ended'),
            self::$QUESTION_TYPE_GROUP_LETTERS_SHORT_ANSWER => trans('EBook/questions.question_type.group_letters_short_answer'),
            self::$QUESTION_TYPE_GROUP_LIST_SINGLE_CHOICE => trans('EBook/questions.question_type.group_list_single_choice'),
            self::$QUESTION_TYPE_GROUP_ORDERING => trans('EBook/questions.question_type.group_ordering'),

            self::$QUESTION_TYPE_GROUP_IMAGE_QUESTIONS => trans('EBook/questions.question_type.group_image_questions'),
            self::$QUESTION_TYPE_GROUP_AUDIO_QUESTIONS => trans('EBook/questions.question_type.group_audio_questions'),
            self::$QUESTION_TYPE_GROUP_VIDEO_QUESTIONS => trans('EBook/questions.question_type.group_video_questions'),
        ];
    }

    public static function getAllCategories()
    {
        return [
            self::$QUESTION_CATEGORY_CREATING => trans('EBook/questions.category.creating'),
            self::$QUESTION_CATEGORY_EVALUATING => trans('EBook/questions.category.evaluating'),
            self::$QUESTION_CATEGORY_ANALYZING => trans('EBook/questions.category.analyzing'),
            self::$QUESTION_CATEGORY_APPLYING => trans('EBook/questions.category.applying'),
            self::$QUESTION_CATEGORY_UNDERSTANDING => trans('EBook/questions.category.understanding'),
            self::$QUESTION_CATEGORY_REMEMBERING => trans('EBook/questions.category.remembering'),

        ];
    }

    public static function getAllQuestionLevelsOld()
    {
        return [
            self::$QUESTION_LEVEL_LEVEL_1 => trans('EBook/questions.level.level_1'),
            self::$QUESTION_LEVEL_LEVEL_2 => trans('EBook/questions.level.level_2'),
            self::$QUESTION_LEVEL_LEVEL_3 => trans('EBook/questions.level.level_3'),
        ];
    }

    public static function getAllQuestionLevels()
{
    return [
        self::$QUESTION_LEVEL_BEGINNER => trans('EBook/questions.level.beginner'),
        self::$QUESTION_LEVEL_INTERMEDIATE => trans('EBook/questions.level.intermediate'),
        self::$QUESTION_LEVEL_ADVANCED => trans('EBook/questions.level.advanced'),
        self::$QUESTION_LEVEL_EXPERT => trans('EBook/questions.level.expert'),
    ];
}

    static function getQuestionType($type)
    {
        return trans('EBook/questions.question_type.' . $type);
    }

    static function getAllQuestionType()
    {
        return self::getAllTypes();
    }

    static function getAllQuestionTypeWithFilter($question_id = null)
    {
        $question = Question::find($question_id);
        $type = $question ? $question->question_type : null;
        $types = self::getAllTypes();
        switch ($type) {
            case self::$QUESTION_TYPE_GROUP_IMAGE_SINGLE_CHOICE:
            case self::$QUESTION_TYPE_GROUP_WORD_SINGLE_CHOICE:
            case self::$QUESTION_TYPE_GROUP_IMAGE_WORD_SINGLE_CHOICE:
            case self::$QUESTION_TYPE_GROUP_ROUNDED_SINGLE_CHOICE:
            case self::$QUESTION_TYPE_GROUP_RADIO_SINGLE_CHOICE:
            case self::$QUESTION_TYPE_GROUP_LIST_SINGLE_CHOICE:
                return collect($types)->only([self::$QUESTION_TYPE_SINGLE_CHOICE])->toArray();
            case self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK:
            case self::$QUESTION_TYPE_GROUP_RAW_FILL_IN_BLANK:
            case self::$QUESTION_TYPE_GROUP_ROUNDED_FILL_IN_BLANK:
            case self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_IMAGE_ANSWER:
            case self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_COMPLETE_WORDS:
            case self::$QUESTION_TYPE_GROUP_SHORT_ANSWER:
            case self::$QUESTION_TYPE_GROUP_LETTERS_SHORT_ANSWER:
                return collect($types)->only([self::$QUESTION_TYPE_FILL_IN_THE_BLANK])->toArray();
            case self::$QUESTION_TYPE_GROUP_SHORT_ANSWER2:
                return collect($types)->only([self::$QUESTION_TYPE_SHORT_ANSWER])->toArray();
            case self::$QUESTION_TYPE_GROUP_OPEN_ENDED:
                return collect($types)->only([self::$QUESTION_TYPE_OPEN_ENDED])->toArray();
            case self::$QUESTION_TYPE_GROUP_ORDERING:
                return collect($types)->only([self::$QUESTION_TYPE_ORDERING])->toArray();
            case self::$QUESTION_TYPE_GROUP_ODD_WORD:
                return collect($types)->only([self::$QUESTION_TYPE_ODD_WORD])->toArray();
            case self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE2:
            case self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE:
                return collect($types)->only([self::$QUESTION_TYPE_MULTIPLE_CHOICE])->toArray();
            case self::$QUESTION_TYPE_GROUP_TRUE_FALSE:
                return collect($types)->only([self::$QUESTION_TYPE_TRUE_FALSE])->toArray();
            case self::$QUESTION_TYPE_GROUP_IMAGE_QUESTIONS:
            case self::$QUESTION_TYPE_GROUP_AUDIO_QUESTIONS:
            case self::$QUESTION_TYPE_GROUP_VIDEO_QUESTIONS:
                return collect($types)->only(collect(self::getAllTypes())->keys()->toArray())->toArray();
            default:
                return $types;
        }
    }

    static function checkQuestionsTypeHaveAnswers($type)
    {

        switch ($type) {
            case self::$QUESTION_TYPE_SHORT_ANSWER:
            case self::$QUESTION_TYPE_ATTACHMENT_FILE:
            case self::$QUESTION_TYPE_DRAWING:
            case self::$QUESTION_TYPE_COLORING:
            case self::$QUESTION_TYPE_OPEN_ENDED:
            case self::$QUESTION_TYPE_TRAIL:
            case self::$QUESTION_TYPE_BIG_IMAGE_WITH_AUDIO:
            case self::$QUESTION_TYPE_BIG_IMAGE_WITH_VIDEO:
                return false;
                break;
            default:
                return true;
        }
    }

    static function checkQuestionsIsGroupQuestions($type)
    {
        $groups = [
            self::$QUESTION_TYPE_GROUP_TRUE_FALSE,
            self::$QUESTION_TYPE_GROUP_IMAGE_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK,
            self::$QUESTION_TYPE_GROUP_ROUNDED_FILL_IN_BLANK,
            self::$QUESTION_TYPE_GROUP_SHORT_ANSWER,
            self::$QUESTION_TYPE_GROUP_SHORT_ANSWER2,
            self::$QUESTION_TYPE_GROUP_OPEN_ENDED,
            self::$QUESTION_TYPE_GROUP_LETTERS_SHORT_ANSWER,
            self::$QUESTION_TYPE_GROUP_LIST_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_WORD_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_IMAGE_WORD_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_ROUNDED_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_RADIO_SINGLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_IMAGE_ANSWER,
            self::$QUESTION_TYPE_GROUP_FILL_IN_BLANK_COMPLETE_WORDS,
            self::$QUESTION_TYPE_GROUP_RAW_FILL_IN_BLANK,
            self::$QUESTION_TYPE_GROUP_ODD_WORD,
            self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE,
            self::$QUESTION_TYPE_GROUP_MULTIPLE_CHOICE2,
            self::$QUESTION_TYPE_GROUP_ORDERING,
            self::$QUESTION_TYPE_GROUP_IMAGE_QUESTIONS,
            self::$QUESTION_TYPE_GROUP_AUDIO_QUESTIONS,
            self::$QUESTION_TYPE_GROUP_VIDEO_QUESTIONS,
        ];

        return in_array($type, $groups);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', 1);
    }

    public static function getImageDirection()
    {
        return [
            '' => '',
            'top' => 'Top',
            'left' => 'Left',
            'right' => 'Right',
            'bottom' => 'Bottom',

        ];
    }

    /**
     * Get the model's children.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function children()
    {
        return $this->hasMany(static::class, $this->getParentKeyName(), $this->getLocalKeyName())->orderby('question_order', 'asc')
            ->orderby('question_order', 'asc');
    }

    public function questionCategory()
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }
}
