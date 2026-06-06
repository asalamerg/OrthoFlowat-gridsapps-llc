<?php

namespace App\Http\Controllers\Admin\Surveys;

use App\DataTables\Admin\SurveyResponseDataTable;
use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SurveyResponsesExport;

class ResponseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_survey_responses');
        $this->middleware('permission:delete_survey_responses', ['only' => ['destroy']]);
        $this->middleware('permission:export_survey_responses', ['only' => ['export']]);
    }

    /**
     * Display listing of responses for a survey.
     */
    public function index(Request $request, $surveyId)
    {
        $survey = Survey::findOrFail($surveyId);

        $responses = SurveyResponse::where('survey_id', $surveyId)
            ->with(['user', 'answers.question'])
            ->when($request->is_complete !== null, function ($q) use ($request) {
                $q->where('is_complete', $request->is_complete);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->date_to, function ($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.surveys.responses.index', compact('survey', 'responses'));
    }

    /**
     * Display a single response.
     */
    public function show($surveyId, $responseId)
    {
        $survey = Survey::with('questions.options')->findOrFail($surveyId);
        $response = SurveyResponse::with(['user', 'answers.question', 'answers.option'])
            ->where('survey_id', $surveyId)
            ->findOrFail($responseId);

        return view('admin.surveys.responses.show', compact('survey', 'response'));
    }

    /**
     * Delete a response.
     */
    public function destroy($surveyId, $responseId)
    {
        try {
            DB::beginTransaction();

            $response = SurveyResponse::where('survey_id', $surveyId)
                ->findOrFail($responseId);

            $response->delete();

            DB::commit();
            Alert::success(__('surveys.responses'), __('lang.deleted_successfully'));

            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('surveys.responses'), $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Export responses to Excel/CSV.
     */
    public function export(Request $request, $surveyId)
    {
        $survey = Survey::with('questions')->findOrFail($surveyId);
        $format = $request->format ?? 'xlsx';

        $filename = 'survey-responses-' . $survey->slug . '-' . now()->format('Y-m-d') . '.' . $format;

        return Excel::download(new SurveyResponsesExport($survey), $filename);
    }

    /**
     * Analytics dashboard for a survey.
     */
    public function analytics($surveyId)
    {
        $survey = Survey::with(['questions.options'])->findOrFail($surveyId);

        $stats = [
            'total_responses' => $survey->responses()->count(),
            'completed_responses' => $survey->completedResponses()->count(),
            'completion_rate' => $survey->completion_rate,
            'average_duration' => $survey->average_duration,
            'responses_today' => $survey->responses()->whereDate('created_at', today())->count(),
            'responses_this_week' => $survey->responses()->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];

        // Get analytics per question
        $questionAnalytics = [];
        foreach ($survey->questions as $question) {
            $questionAnalytics[$question->id] = $question->getAnalytics();
        }

        // Responses over time (last 30 days)
        $responsesOverTime = $survey->responses()
            ->where('is_complete', true)
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count', 'date')
            ->toArray();

        return view('admin.surveys.analytics', compact('survey', 'stats', 'questionAnalytics', 'responsesOverTime'));
    }
}
