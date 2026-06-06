<?php

namespace App\Http\Controllers\Admin\Surveys;

use App\DataTables\Admin\SurveyDataTable;
use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyQuestion;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;

class SurveyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_surveys|create_surveys|update_surveys|delete_surveys', ['only' => ['index']]);
        $this->middleware('permission:create_surveys', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_surveys', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_surveys', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of surveys.
     */
    public function index(SurveyDataTable $dataTable)
    {
        return $dataTable->render('admin.surveys.index');
    }

    /**
     * Show the form for creating a new survey.
     */
    public function create()
    {
        $questionTypes = SurveyQuestion::TYPES;
        return view('admin.surveys.create', compact('questionTypes'));
    }

    /**
     * Store a newly created survey.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:draft,published,archived',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        try {
            DB::beginTransaction();

            $survey = Survey::create([
                'title' => $request->title,
                'description' => $request->description,
                'slug' => Str::slug($request->title) . '-' . Str::random(6),
                'status' => $request->status ?? 'draft',
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'allow_anonymous' => $request->boolean('allow_anonymous', true),
                'allow_multiple' => $request->boolean('allow_multiple', false),
                'max_responses' => $request->max_responses,
                'show_progress' => $request->boolean('show_progress', true),
                'randomize_questions' => $request->boolean('randomize_questions', false),
                'success_message' => $request->success_message,
                'redirect_url' => $request->redirect_url,
                'created_by' => auth('admin')->id(),
            ]);

            DB::commit();
            Alert::success(__('surveys.plural'), __('lang.added_successfully'));

            return redirect()->route('surveys.edit', $survey->id);

        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('surveys.plural'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified survey.
     */
    public function show($id)
    {
        $survey = Survey::with(['questions.options', 'responses'])->findOrFail($id);
        return view('admin.surveys.show', compact('survey'));
    }

    /**
     * Show the form for editing the specified survey.
     */
    public function edit($id)
    {
        $survey = Survey::with(['questions.options'])->findOrFail($id);
        $questionTypes = SurveyQuestion::TYPES;
        return view('admin.surveys.edit', compact('survey', 'questionTypes'));
    }

    /**
     * Update the specified survey.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:draft,published,archived',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        try {
            DB::beginTransaction();

            $survey = Survey::findOrFail($id);
            $survey->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => $request->status ?? $survey->status,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'allow_anonymous' => $request->boolean('allow_anonymous'),
                'allow_multiple' => $request->boolean('allow_multiple'),
                'max_responses' => $request->max_responses,
                'show_progress' => $request->boolean('show_progress'),
                'randomize_questions' => $request->boolean('randomize_questions'),
                'success_message' => $request->success_message,
                'redirect_url' => $request->redirect_url,
            ]);

            DB::commit();
            Alert::success(__('surveys.plural'), __('lang.updated_successfully'));

            return redirect()->back();

        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('surveys.plural'), $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Remove the specified survey.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $survey = Survey::findOrFail($id);
            $survey->delete();

            DB::commit();
            Alert::success(__('surveys.plural'), __('lang.deleted_successfully'));

            return redirect()->route('surveys.index');

        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('surveys.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Clone a survey.
     */
    public function clone($id)
    {
        try {
            DB::beginTransaction();

            $survey = Survey::with(['questions.options'])->findOrFail($id);
            $newSurvey = $survey->duplicate();

            DB::commit();
            Alert::success(__('surveys.plural'), __('lang.cloned_successfully'));

            return redirect()->route('surveys.edit', $newSurvey->id);

        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error(__('surveys.plural'), $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Update survey status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:draft,published,archived',
        ]);

        $survey = Survey::findOrFail($id);
        $survey->update(['status' => $request->status]);

        return response()->json(['success' => true, 'status' => $survey->status]);
    }
}