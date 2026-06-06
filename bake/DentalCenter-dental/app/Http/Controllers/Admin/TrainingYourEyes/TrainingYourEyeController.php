<?php

namespace App\Http\Controllers\Admin\TrainingYourEyes;

use App\DataTables\Admin\TrainingYourEyeDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\TrainingYourEyes\CreateTrainingYourEyeRequest;
use App\Http\Requests\Admin\TrainingYourEyes\UpdateTrainingYourEyeRequest;
use App\Models\TrainingYourEye;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TrainingYourEyeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_training_your_eyes|create_training_your_eyes|update_training_your_eyes|delete_training_your_eyes', ['only' => ['index']]);
        $this->middleware('permission:create_training_your_eyes', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_training_your_eyes', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_training_your_eyes', ['only' => ['delete']]);
    }


    /**
     * List TrainingYourEye
     * @param TrainingYourEyeDataTable $training_your_eyeDataTable
     * @return mixed
     */
    public function index(TrainingYourEyeDataTable $training_your_eyeDataTable)
    {

        return $training_your_eyeDataTable->render('admin.training_your_eyes.index');

    }

    /**
     * Create TrainingYourEye
     *
     */
    public function create()
    {

        return view('admin.training_your_eyes.create');
    }

    /**
     * Store TrainingYourEye
     * @param CreateTrainingYourEyeRequest $request
     * @return RedirectResponse
     */
    public function store(CreateTrainingYourEyeRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $training_your_eye = TrainingYourEye::create($request_data);
            //insert  tags
            if ($request->has('tags') && !empty($request->tags)) {
                $training_your_eye->syncTags(explode(",", $request->tags));
            }
            Alert::success(trans('training_your_eyes.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('training_your_eyes.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit TrainingYourEye
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var TrainingYourEye $training_your_eye */
        $training_your_eye = TrainingYourEye::find($id);


        if (empty($training_your_eye)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('training_your_eyes.index'));
        }
        return view('admin.training_your_eyes.edit', compact('training_your_eye'));
    }

    /**
     * Update TrainingYourEye
     * @param $id
     * @param UpdateTrainingYourEyeRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateTrainingYourEyeRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var TrainingYourEye $training_your_eye */
            $training_your_eye = TrainingYourEye::find($id);

            if (empty($training_your_eye)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('training_your_eyes.index'));
            }


            $request_data = $request->except('_token');

            $training_your_eye->fill($request_data);
            $training_your_eye->save();


            Alert::success(trans('training_your_eyes.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('training_your_eyes.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete TrainingYourEye
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $training_your_eye = TrainingYourEye::find($id);
            // Delete training_your_eye
            $training_your_eye->delete();

            DB::commit();
            Alert::success(trans('training_your_eyes.plural'), __('lang.deleted_successfully'));
            return redirect()->route('training_your_eyes.index');

        } catch (\Throwable $th) {
            Alert::error(trans('training_your_eyes.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
