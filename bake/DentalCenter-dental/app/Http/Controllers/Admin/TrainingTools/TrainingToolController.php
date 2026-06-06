<?php

namespace App\Http\Controllers\Admin\TrainingTools;

use App\DataTables\Admin\TrainingToolDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\TrainingTools\CreateTrainingToolRequest;
use App\Http\Requests\Admin\TrainingTools\UpdateTrainingToolRequest;
use App\Models\TrainingTool;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TrainingToolController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_training_tools|create_training_tools|update_training_tools|delete_training_tools', ['only' => ['index']]);
        $this->middleware('permission:create_training_tools', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_training_tools', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_training_tools', ['only' => ['delete']]);
    }


    /**
     * List TrainingTool
     * @param TrainingToolDataTable $training_toolDataTable
     * @return mixed
     */
    public function index(TrainingToolDataTable $training_toolDataTable)
    {

        return $training_toolDataTable->render('admin.training_tools.index');

    }

    /**
     * Create TrainingTool
     *
     */
    public function create()
    {

        return view('admin.training_tools.create');
    }

    /**
     * Store TrainingTool
     * @param CreateTrainingToolRequest $request
     * @return RedirectResponse
     */
    public function store(CreateTrainingToolRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $training_tool = TrainingTool::create($request_data);
            //insert  tags
            if ($request->has('tags') && !empty($request->tags)) {
                $training_tool->syncTags(explode(",", $request->tags));
            }
            Alert::success(trans('training_tools.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('training_tools.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit TrainingTool
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var TrainingTool $training_tool */
        $training_tool = TrainingTool::find($id);


        if (empty($training_tool)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('training_tools.index'));
        }
        return view('admin.training_tools.edit', compact('training_tool'));
    }

    /**
     * Update TrainingTool
     * @param $id
     * @param UpdateTrainingToolRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateTrainingToolRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var TrainingTool $training_tool */
            $training_tool = TrainingTool::find($id);

            if (empty($training_tool)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('training_tools.index'));
            }


            $request_data = $request->except('_token');

            $training_tool->fill($request_data);
            $training_tool->save();


            Alert::success(trans('training_tools.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('training_tools.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete TrainingTool
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $training_tool = TrainingTool::find($id);
            // Delete training_tool
            $training_tool->delete();

            DB::commit();
            Alert::success(trans('training_tools.plural'), __('lang.deleted_successfully'));
            return redirect()->route('training_tools.index');

        } catch (\Throwable $th) {
            Alert::error(trans('training_tools.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
