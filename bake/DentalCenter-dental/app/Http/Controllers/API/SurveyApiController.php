<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Controllers\Controller;
use App\Http\Resources\SurveyResource;
use App\Models\ResponseAnswer;
use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SurveyApiController extends AppBaseController
{
    /**
     * Get all published and active surveys
     */
    public function index()
    {
        try {
            $surveys = Survey::active()->get();

            return $this->sendResponse(
                SurveyResource::collection($surveys),
                __('lang.api.retrieved', ['model' => 'Surveys'])
            );

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    /**
     * Get survey by slug for public filling
     */
    public function show($slug)
    {
        try {
            $survey = Survey::with([
                'questions' => function ($q) {
                    $q->orderBy('order');
                },
                'questions.options'
            ])
                ->where('slug', $slug)
                ->where('status', 'published')
                ->first();

            if (!$survey) {
                return $this->sendError('Survey not found or not available', 404);
            }

            if (!$survey->isActive()) {
                return $this->sendError('This survey is no longer accepting responses', 403);
            }

            // Check if user can submit
            $userId = auth()->id();
            $ip = request()->ip();

            if (!$survey->canUserSubmit($userId, $ip)) {
                return $this->sendError('You have already submitted a response to this survey', 403);
            }

            return $this->sendResponse(
                new SurveyResource($survey),
                __('lang.api.retrieved', ['model' => 'Survey'])
            );

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }

    /**
     * Submit response to survey
     */
    public function respond(Request $request, $slug)
    {
        try {
            $survey = Survey::with(['questions.options'])->where('slug', $slug)->first();

            if (!$survey || !$survey->isActive()) {
                return $this->sendError('Survey not available', 404);
            }

            $userId = auth()->id();
            $ip = $request->ip();

            if (!$survey->canUserSubmit($userId, $ip)) {
                return $this->sendError('You have already submitted a response', 403);
            }

            // Build validation rules dynamically
            $rules = [];
            foreach ($survey->questions as $question) {
                $questionRules = $question->getValidationRulesArray();
                $rules["answers.{$question->id}"] = implode('|', $questionRules);
            }

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                return $this->sendError('Validation failed', 422, $validator->errors()); // Assuming sendError handles data/errors
            }

            DB::beginTransaction();

            // Create response
            $response = SurveyResponse::create([
                'survey_id' => $survey->id,
                'user_id' => $userId,
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'started_at' => $request->started_at ?? now(),
                'completed_at' => now(),
                'is_complete' => true,
                'metadata' => $request->metadata,
            ]);

            // Calculate duration
            if ($response->started_at) {
                $response->duration_seconds = $response->started_at->diffInSeconds($response->completed_at);
                $response->save();
            }

            // Save answers
            $answers = $request->input('answers', []);
            foreach ($survey->questions as $question) {
                $answerValue = $answers[$question->id] ?? null;

                if ($answerValue === null && !$question->is_required) {
                    continue;
                }

                $answerData = [
                    'response_id' => $response->id,
                    'question_id' => $question->id,
                    'option_id' => null,
                    'answer_text' => null,
                    'answer_file' => null,
                ];

                switch ($question->type) {
                    case 'radio':
                    case 'select':
                        // Find option by value
                        $option = $question->options->firstWhere('value', $answerValue);
                        $answerData['option_id'] = $option?->id;
                        $answerData['answer_text'] = $answerValue;
                        break;

                    case 'checkbox':
                        // Multiple values as JSON
                        $answerData['answer_text'] = is_array($answerValue)
                            ? json_encode($answerValue)
                            : $answerValue;
                        break;

                    case 'file':
                        // Handle file upload
                        if ($request->hasFile("answers.{$question->id}")) {
                            $file = $request->file("answers.{$question->id}");
                            $path = $file->store('survey-uploads/' . $survey->id, 'public');
                            $answerData['answer_file'] = $path;
                        }
                        break;

                    default:
                        $answerData['answer_text'] = $answerValue;
                }

                ResponseAnswer::create($answerData);
            }

            DB::commit();

            return $this->sendResponse(
                [
                    'redirect_url' => $survey->redirect_url,
                    'response_id' => $response->id,
                ],
                $survey->success_message ?? 'Thank you for your response!'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('Failed to submit response: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Upload file for survey question
     */
    public function uploadFile(Request $request, $slug)
    {
        try {
            $validator = Validator::make($request->all(), [
                'file' => 'required|file|max:5120', // 5MB max
                'question_id' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return $this->sendError('Validation Failed', 422); // Validation error
            }

            $survey = Survey::where('slug', $slug)->first();

            if (!$survey) {
                return $this->sendError('Survey not found', 404);
            }

            $file = $request->file('file');
            $filename = Str::random(20) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('survey-uploads/' . $survey->id, $filename, 'public');

            return $this->sendResponse(
                [
                    'path' => $path,
                    'url' => Storage::url($path),
                ],
                __('lang.api.saved', ['model' => 'File'])
            );

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage());
        }
    }
}
