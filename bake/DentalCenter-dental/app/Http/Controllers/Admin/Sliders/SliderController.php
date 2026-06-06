<?php

namespace App\Http\Controllers\Admin\Sliders;

use App\DataTables\Admin\SliderDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Sliders\CreateSliderRequest;
use App\Http\Requests\Admin\Sliders\UpdateSliderRequest;
use App\Models\Slider;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class SliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_sliders|create_sliders|update_sliders|delete_sliders', ['only' => ['index']]);
        $this->middleware('permission:create_sliders', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_sliders', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_sliders', ['only' => ['delete']]);
    }


    /**
     * List
     * @param SliderDataTable $sliderDataTable
     * @return mixed
     */
    public function index(SliderDataTable $sliderDataTable)
    {

        return $sliderDataTable->render('admin.sliders.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.sliders.create');
    }

    /**
     * Store
     * @param CreateSliderRequest $request
     * @return RedirectResponse
     */
    public function store(CreateSliderRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $slider = Slider::create($request_data);

            Alert::success(trans('sliders.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('sliders.plural'), $exception->getMessage());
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
        /** @var Slider $slider */
        $slider = Slider::find($id);


        if (empty($slider)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('sliders.index'));
        }
        return view('admin.sliders.edit', compact('slider'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateSliderRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateSliderRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Slider $slider */
            $slider = Slider::find($id);

            if (empty($slider)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('sliders.index'));
            }

            $request_data = $request->except('_token');

            $slider->fill($request_data);
            $slider->save();


            Alert::success(trans('sliders.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('sliders.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Slider
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $slider = Slider::find($id);
            // Delete slider
            $slider->delete();

            DB::commit();
            Alert::success(trans('sliders.plural'), __('lang.deleted_successfully'));
            return redirect()->route('sliders.index');

        } catch (\Throwable $th) {
            Alert::error(trans('sliders.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
