<?php

namespace App\Http\Controllers\Admin\EBook\Skills;

use App\DataTables\Admin\EBook\SkillDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EBook\Skills\CreateSkillRequest;
use App\Http\Requests\Admin\EBook\Skills\UpdateSkillRequest;
use App\Models\EBook\Skill;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SkillController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_skills|create_e_books_skills|update_e_books_skills|delete_e_books_skills', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_skills', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_skills', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_skills', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SkillDataTable $skillDataTable
     * @return mixed
     */
    public function index(SkillDataTable $skillDataTable)
    {

        return $skillDataTable->render('admin.e-books.skills.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.skills.create');
    }

    /**
     * Store
     * @param CreateSkillRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSkillRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token']);

            // Store Data
            $skill = Skill::create($request_data);

            Alert::success(trans('EBook/skills.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/skills.plural'), $exception->getMessage());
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
        /** @var Skill $skill */
        $skill = Skill::find($id);


        if (empty($skill)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.skills.index'));
        }
        return view('admin.e-books.skills.edit', compact('skill'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSkillRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSkillRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Skill $skill */
            $skill = Skill::find($id);

            if (empty($skill)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.skills.index'));
            }

            $request_data = $request->except(['_token']);

            $skill->fill($request_data);
            $skill->save();

            Alert::success(trans('EBook/skills.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/skills.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Skill
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $skill = Skill::find($id);
            // Delete skill
            $skill->delete();

            DB::commit();
            Alert::success(trans('EBook/skills.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.skills.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/skills.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
