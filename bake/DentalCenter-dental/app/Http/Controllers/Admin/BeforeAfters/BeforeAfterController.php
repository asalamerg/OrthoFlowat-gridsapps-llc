<?php

namespace App\Http\Controllers\Admin\BeforeAfters;

use App\DataTables\Admin\BeforeAfterDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\Admin\BeforeAfters\CreateBeforeAfterRequest;
use App\Http\Requests\Admin\BeforeAfters\UpdateBeforeAfterRequest;
use App\Models\BeforeAfter;
use App\Models\Services;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BeforeAfterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_before_afters|create_before_afters|update_before_afters|delete_before_afters', ['only' => ['index']]);
        $this->middleware('permission:create_before_afters', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_before_afters', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_before_afters', ['only' => ['delete']]);
    }


    /**
     * List BeforeAfter
     * @param BeforeAfterDataTable $beforeAfterDataTable
     * @return mixed
     */
    public function index(Request $request)
    {
        $services = \App\Models\Services::where('status', true)->get()->pluck('title', 'id');

        $query = BeforeAfter::with(['service', 'doctor'])
            ->withCount([])
            ->latest();

        // Filter by service
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }

        // Filter by consent status
        if ($request->filled('consent')) {
            $query->where('consent_status', $request->consent === 'approved');
        }

        // Filter by visibility
        if ($request->filled('visibility')) {
            $query->where('visibility', $request->visibility);
        }

        $cases = $query->paginate(12)->withQueryString();

        return view('admin.before_afters.index', compact('cases', 'services'));
    }

    /**
     * Create BeforeAfter
     *
     */
    public function create()
    {
        $services = Services::all()->pluck('title', 'id')->toArray();
        $doctors = Doctor::all()->pluck('name', 'id')->toArray();
        $patients = Patient::pluck('name', 'id')->toArray();

        return view('admin.before_afters.create', compact('services', 'doctors', 'patients'));
    }

    /**
     * Store BeforeAfter
     * @param CreateBeforeAfterRequest $request
     * @return RedirectResponse
     */
    public function store(CreateBeforeAfterRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token', 'tags');


            // Store Data
            $beforeAfter = BeforeAfter::create($request_data);

            if ($request->has('tags')) {
                $beforeAfter->syncTags($request->tags);
            }

            Alert::success(trans('before_afters.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('before_afters.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Edit BeforeAfter
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var BeforeAfter $beforeAfter */
        $beforeAfter = BeforeAfter::find($id);


        if (empty($beforeAfter)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('before_afters.index'));
        }

        $services = Services::all()->pluck('title', 'id')->toArray();
        $doctors = Doctor::all()->pluck('name', 'id')->toArray();
        $patients = Patient::pluck('name', 'id')->toArray();

        return view('admin.before_afters.edit', compact('beforeAfter', 'services', 'doctors', 'patients'));
    }

    /**
     * Update BeforeAfter
     * @param $id
     * @param UpdateBeforeAfterRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBeforeAfterRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var BeforeAfter $beforeAfter */
            $beforeAfter = BeforeAfter::find($id);

            if (empty($beforeAfter)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except('_token', 'tags');

            $beforeAfter->fill($request_data);
            $beforeAfter->save();

            if ($request->has('tags')) {
                $beforeAfter->syncTags($request->tags);
            }

            Alert::success(trans('before_afters.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('before_afters.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete BeforeAfter
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $beforeAfter = BeforeAfter::find($id);
            // Delete beforeAfter
            $beforeAfter->delete();

            DB::commit();
            Alert::success(trans('before_afters.plural'), __('lang.deleted_successfully'));
            return redirect()->route('before_afters.index');
        } catch (\Throwable $th) {
            Alert::error(trans('before_afters.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }
}
