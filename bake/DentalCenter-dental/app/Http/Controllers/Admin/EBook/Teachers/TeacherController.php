<?php

namespace App\Http\Controllers\Admin\EBook\Teachers;

use App\DataTables\Admin\EBook\TeacherDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Teachers\CreateTeacherRequest;
use App\Http\Requests\Admin\EBook\Teachers\UpdateTeacherRequest;
use App\Models\EBook\Teacher;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TeacherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_teachers|create_e_books_teachers|update_e_books_teachers|delete_e_books_teachers', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_teachers', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_teachers', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_teachers', ['only' => ['delete']]);
    }


    /**
     * List
     * @param TeacherDataTable $teacherDataTable
     * @return mixed
     */
    public function index(TeacherDataTable $teacherDataTable)
    {

        return $teacherDataTable->render('admin.e-books.teachers.index');
    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.teachers.create');
    }

    /**
     * Store
     * @param CreateTeacherRequest $request
     * @return RedirectResponse
     */
    public function store(CreateTeacherRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token', 'password', 'school_ids', 'school_classes_ids']);
            $request_data['password'] = bcrypt($request->password);
            $request_data['social_media'] = json_encode($request->social_media);


            // Store Data
            $teacher = Teacher::create($request_data);
            // Sync schools
            if ($request->filled('school_ids')) {
                $teacher->schools()->sync($request->school_ids);
            }

            // Sync school classes
            DB::table('school_class_teacher')
                ->where('teacher_id', $teacher->id)
                ->delete();
            if (is_array($request->school_classes_ids)) {
                foreach ($request->school_classes_ids as $key => $school_class) {
                    foreach ($school_class as $class)
                        DB::table('school_class_teacher')->updateOrInsert([
                            'teacher_id' => $teacher->id,
                            'school_id' => $key,
                            'school_class_id' => $class,
                        ]);
                }
            }
            Alert::success(trans('EBook/teachers.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/teachers.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Edit
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Teacher $teacher */
        $teacher = Teacher::find($id);


        if (empty($teacher)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.teachers.index'));
        }
        return view('admin.e-books.teachers.edit', compact('teacher'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateTeacherRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateTeacherRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Teacher $teacher */
            $teacher = Teacher::find($id);

            if (empty($teacher)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.teachers.index'));
            }

            $request_data = $request->except(['_token', 'school_ids', 'school_classes_ids']);
            if ($request->has('password') && $request->password != null) {
                $request_data['password'] = bcrypt($request->password);
            }
            $request_data['social_media'] = json_encode($request->social_media);

            $teacher->fill($request_data);
            $teacher->save();

            $teacher->schools()->sync($request->school_ids); //sync school_ids
            DB::table('school_class_teacher')->where('teacher_id', $teacher->id)->delete();
            foreach ($request->school_classes_ids as $key => $school_class) {
                foreach ($school_class as $class)
                    DB::table('school_class_teacher')->updateOrInsert([
                        'teacher_id' => $teacher->id,
                        'school_id' => $key,
                        'school_class_id' => $class,
                    ]);
            }

            Alert::success(trans('EBook/teachers.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/teachers.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Teacher
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $teacher = Teacher::find($id);
            // Delete teacher
            $teacher->delete();

            DB::commit();
            Alert::success(trans('EBook/teachers.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.teachers.index');
        } catch (\Throwable $th) {
            Alert::error(trans('EBook/teachers.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    public function ajax_school_class_form(Request $request)
    {
        $school_ids = $request->school_ids;
        $schools = School::whereIn('id', $school_ids)->get();
        return view('admin.e-books.includes.ajax_school_class_form', ['schools' => $schools]);
    }
}
