<?php

namespace App\Http\Controllers\Admin\Testimonials;

use App\DataTables\Admin\TestimonialDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Testimonials\CreateTestimonialRequest;
use App\Http\Requests\Admin\Testimonials\UpdateTestimonialRequest;
use App\Models\Testimonial;
use App\Models\Patient;
use App\Models\Services;
use App\Models\Doctor;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_testimonials|create_testimonials|update_testimonials|delete_testimonials', ['only' => ['index']]);
         $this->middleware('permission:create_testimonials', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_testimonials', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_testimonials', ['only' => ['delete']]);
    }


    /**
     * List
     * @param TestimonialDataTable $testimonialDataTable
     * @return mixed
     */
    public function index(TestimonialDataTable $testimonialDataTable)
    {

        return $testimonialDataTable->render('admin.testimonials.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {
        $patients = Patient::pluck('name', 'id')->toArray();
        $services = Services::all()->pluck('title', 'id')->toArray();
        $doctors = Doctor::all()->pluck('name', 'id')->toArray();

        return view('admin.testimonials.create', compact('patients', 'services', 'doctors'));
    }

    /**
     * Store
     * @param CreateTestimonialRequest $request
     * @return RedirectResponse
     */
    public function store(CreateTestimonialRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $testimonial = Testimonial::create($request_data);
            Alert::success(trans('testimonials.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('testimonials.plural'), $exception->getMessage());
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
        /** @var Testimonial $Testimonial */
        $testimonial = Testimonial::find($id);


        if (empty($testimonial)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('testimonials.index'));
        }

        $patients = Patient::pluck('name', 'id')->toArray();
        $services = Services::all()->pluck('title', 'id')->toArray();
        $doctors = Doctor::all()->pluck('name', 'id')->toArray();

        return view('admin.testimonials.edit', compact('testimonial', 'patients', 'services', 'doctors'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateTestimonialRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateTestimonialRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Testimonial $Testimonial */
            $testimonial = Testimonial::find($id);

            if (empty($testimonial)) {
                session()->flash('error', __('lang.not_found'));

                 return redirect()->back();
            }

            $request_data = $request->except('_token');

            $testimonial->fill($request_data);
            $testimonial->save();

            Alert::success(trans('testimonials.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('testimonials.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Testimonial
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $testimonial = Testimonial::find($id);
            // Delete testimonial
            $testimonial->delete();

            DB::commit();
            Alert::success(trans('testimonials.plural'), __('lang.deleted_successfully'));
            return redirect()->route('testimonials.index');

        } catch (\Throwable $th) {
            Alert::error(trans('testimonials.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
