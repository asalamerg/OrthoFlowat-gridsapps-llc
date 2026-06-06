<?php

namespace App\Http\Controllers\Admin\Surveys;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuestionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:update_surveys');
    }

    /**
     * Get all questions for a survey (AJAX)
     */
    public function index($surveyId)
    {
        $survey = Survey::with(['questions.options'])->findOrFail($surveyId);

        return response()->json([
            'success' => true,
            'questions' => $survey->questions,
        ]);
    }

    /**
     * Store a new question
     */
    public function store(Request $request, $surveyId)
    {
        $request->validate([
            'type' => 'required|in:' . implode(',', array_keys(SurveyQuestion::TYPES)),
            'label' => 'required|string|max:500',
            'description' => 'nullable|string',
            'placeholder' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'is_required' => 'boolean',
            'options' => 'array',
            'options.*.label' => 'required_with:options|string',
            'options.*.value' => 'required_with:options|string',
            'settings' => 'nullable|array',
            'conditional_logic' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $survey = Survey::findOrFail($surveyId);

            // Get max order
            $maxOrder = $survey->questions()->max('order') ?? 0;

            $question = SurveyQuestion::create([
                'survey_id' => $survey->id,
                'type' => $request->type,
                'label' => $request->label,
                'description' => $request->description,
                'placeholder' => $request->placeholder,
                'default_value' => $request->default_value,
                'is_required' => $request->boolean('is_required'),
                'order' => $maxOrder + 1,
                'validation_rules' => $request->validation_rules,
                'conditional_logic' => $request->conditional_logic,
                'settings' => $request->settings,
            ]);

            // Create options if applicable
            if ($request->options && $question->hasOptions()) {
                foreach ($request->options as $index => $option) {
                    QuestionOption::create([
                        'question_id' => $question->id,
                        'label' => $option['label'],
                        'value' => $option['value'] ?? Str::slug($option['label']),
                        'order' => $index,
                        'is_other' => $option['is_other'] ?? false,
                    ]);
                }
            }

            $question->load('options');

            DB::commit();

            return response()->json([
                'success' => true,
                'question' => $question,
                'message' => __('lang.added_successfully'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a question
     */
    public function update(Request $request, $surveyId, $questionId)
    {
        $request->validate([
            'type' => 'required|in:' . implode(',', array_keys(SurveyQuestion::TYPES)),
            'label' => 'required|string|max:500',
            'description' => 'nullable|string',
            'placeholder' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'is_required' => 'boolean',
            'options' => 'array',
            'options.*.label' => 'required_with:options|string',
            'options.*.value' => 'required_with:options|string',
            'settings' => 'nullable|array',
            'conditional_logic' => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $question = SurveyQuestion::where('survey_id', $surveyId)
                ->findOrFail($questionId);

            $question->update([
                'type' => $request->type,
                'label' => $request->label,
                'description' => $request->description,
                'placeholder' => $request->placeholder,
                'default_value' => $request->default_value,
                'is_required' => $request->boolean('is_required'),
                'validation_rules' => $request->validation_rules,
                'conditional_logic' => $request->conditional_logic,
                'settings' => $request->settings,
            ]);

            // Update options
            if ($request->has('options') && $question->hasOptions()) {
                $optionsData = collect($request->options);
                $newOptionValues = $optionsData->pluck('value')->filter()->toArray();

                // 1. Delete options that are no longer in the request
                $question->options()->whereNotIn('value', $newOptionValues)->delete();

                // 2. Update existing or create new options
                foreach ($request->options as $index => $optionData) {
                    $value = $optionData['value'] ?? Str::slug($optionData['label']);

                    // Using updateOrCreate ensures we don't delete translations for other languages
                    $question->options()->updateOrCreate(
                        ['value' => $value],
                        [
                            'label' => $optionData['label'],
                            'order' => $index,
                            'is_other' => $optionData['is_other'] ?? false,
                        ]
                    );
                }
            }

            $question->load('options');

            DB::commit();

            return response()->json([
                'success' => true,
                'question' => $question,
                'message' => __('lang.updated_successfully'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a question
     */
    public function destroy($surveyId, $questionId)
    {
        try {
            DB::beginTransaction();

            $question = SurveyQuestion::where('survey_id', $surveyId)
                ->findOrFail($questionId);

            $question->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('lang.deleted_successfully'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reorder questions
     */
    public function reorder(Request $request, $surveyId)
    {
        $request->validate([
            'questions' => 'required|array',
            'questions.*' => 'integer|exists:survey_questions,id',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->questions as $order => $questionId) {
                SurveyQuestion::where('id', $questionId)
                    ->where('survey_id', $surveyId)
                    ->update(['order' => $order]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => __('lang.updated_successfully'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}