<?php

namespace App\Http\Controllers\Admin\EBook\Levels;

use App\DataTables\Admin\EBook\LevelDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Levels\CreateLevelRequest;
use App\Http\Requests\Admin\EBook\Levels\UpdateLevelRequest;
use App\Models\EBook\Level;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class LevelController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_levels|create_e_books_levels|update_e_books_levels|delete_e_books_levels', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_levels', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_levels', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_levels', ['only' => ['delete']]);
    }


    /**
     * List
     * @param LevelDataTable $levelDataTable
     * @return mixed
     */
    public function index(LevelDataTable $levelDataTable)
    {

        return $levelDataTable->render('admin.e-books.levels.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.levels.create');
    }

    /**
     * Store
     * @param CreateLevelRequest $request
     * @return RedirectResponse
     */
    public function store(CreateLevelRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $level = Level::create($request_data);

            Alert::success(trans('EBook/levels.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/levels.plural'), $exception->getMessage());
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
        /** @var Level $level */
        $level = Level::find($id);


        if (empty($level)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.levels.index'));
        }
        return view('admin.e-books.levels.edit', compact('level'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateLevelRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateLevelRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Level $level */
            $level = Level::find($id);

            if (empty($level)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.levels.index'));
            }

            $request_data = $request->except('_token');

            $level->fill($request_data);
            $level->save();


            Alert::success(trans('EBook/levels.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/levels.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Level
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $level = Level::find($id);
            // Delete level
            $level->delete();

            DB::commit();
            Alert::success(trans('EBook/levels.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.levels.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/levels.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
