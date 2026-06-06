<?php

namespace App\Http\Controllers\API\EBook\Student;



use Illuminate\Http\Request;
use App\Models\EBook\Highlight;
use App\Models\EBook\PageSection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AppBaseController;


class HighlightAPIController extends AppBaseController
{
    public function __construct()
    {


        $this->middleware('auth:api-student');

    }

    public function index(Request $request)
    {
        $student_id = auth('api-student')->id();
        $notes = Highlight::with(['page_section', 'student'])
            ->where('student_id', $student_id)
            ->where('type', \request('type','highlight'))
            ->when(request('selected_from') && request('selected_to'), function ($q) {
                $q->whereBetween('created_at', [request('selected_from'), request('selected_to')]);
            })
            ->orderby('id', request('sort', 'desc'))
            ->paginate(env('BACKEND_PAGINATION'));

        $data['highlights'] = $notes;

        return $this->sendResponse($data, trans('backend.api.saved'));

    }

    public function store(Request $request)
    {
        $page_section_id = $request->input('page_section_id');
        $page_section = PageSection::with(['page.lesson.unit.book.level'])->find($page_section_id);
        if (!$page_section)
            return $this->sendError(trans('backend.api.not_found_model', ['model' => trans('backend.page_section')]));

        $request_data = $request->only(['page_section_id', 'description','notes']);
        $request_data['student_id'] = auth('api-student')->id();
        $request_data['type'] = \request('type','highlight');
        $highlight = Highlight::create($request_data);

        return $this->sendResponse($highlight, trans('backend.api.saved'));

    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $note = Highlight::find($id);

            if (!$note)
                return $this->sendError(trans('lang.api.not_found'));


            // Delete quiz
            $note->delete();

            DB::commit();
            return $this->sendSuccess(__('lang.api.deleted'));

        } catch (\Exception $exception) {

            DB::rollBack();
            return $this->sendError($exception->getMessage());

        }
    }


}
