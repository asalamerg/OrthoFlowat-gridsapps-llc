<?php

namespace App\Http\Controllers\Admin\Services;

use App\DataTables\Admin\ServiceDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Services\CreateServiceRequest;
use App\Http\Requests\Admin\Services\UpdateServiceRequest;
use App\Models\Services;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ServicesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_services|create_services|update_services|delete_services', ['only' => ['index']]);
         $this->middleware('permission:create_services', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_services', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_services', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ServiceDataTable $serviceDataTable
     * @return mixed
     */
    public function index(ServiceDataTable $serviceDataTable)
    {

        return $serviceDataTable->render('admin.services.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.services.create');
    }

    /**
     * Store
     * @param CreateServiceRequest $request
     * @return RedirectResponse
     */
    public function store(CreateServiceRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);


            // Store Data
            $service = Services::create($request_data);

            //insert tags
            if ($request->has('tags'))
            {
                $service->syncTags(explode(",", $request->tags));
            }

            Alert::success(trans('services.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('services.plural'), $exception->getMessage());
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
        /** @var Service $Service */
        $service = Services::find($id);


        if (empty($service)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('services.index'));
        }
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateServiceRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateServiceRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Service $Service */
            $service = Services::find($id);

            if (empty($service)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();

            }

            $request_data = $request->except('_token');

            $service->fill($request_data);
            $service->save();

            Alert::success(trans('services.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('services.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Service
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $service = Services::find($id);

            // Delete service
            $service->delete();

            DB::commit();
            Alert::success(trans('services.plural'), __('lang.deleted_successfully'));

            return redirect()->back();

        } catch (\Throwable $th) {
            Alert::error(trans('services.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
