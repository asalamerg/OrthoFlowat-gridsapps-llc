<?php

namespace App\Http\Controllers\Admin\EBook\Countries;

use App\DataTables\Admin\EBook\CountryDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Countries\CreateCountryRequest;
use App\Http\Requests\Admin\EBook\Countries\UpdateCountryRequest;
use App\Models\EBook\Country;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CountryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_countries|create_e_books_countries|update_e_books_countries|delete_e_books_countries', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_countries', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_countries', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_countries', ['only' => ['delete']]);
    }


    /**
     * List
     * @param CountryDataTable $countryDataTable
     * @return mixed
     */
    public function index(CountryDataTable $countryDataTable)
    {

        return $countryDataTable->render('admin.e-books.countries.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.countries.create');
    }

    /**
     * Store
     * @param CreateCountryRequest $request
     * @return RedirectResponse
     */
    public function store(CreateCountryRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $country = Country::create($request_data);

            Alert::success(trans('EBook/countries.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/countries.plural'), $exception->getMessage());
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
        /** @var Country $country */
        $country = Country::find($id);


        if (empty($country)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.countries.index'));
        }
        return view('admin.e-books.countries.edit', compact('country'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateCountryRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCountryRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Country $country */
            $country = Country::find($id);

            if (empty($country)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.countries.index'));
            }

            $request_data = $request->except('_token');

            $country->fill($request_data);
            $country->save();


            Alert::success(trans('EBook/countries.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/countries.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Country
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $country = Country::find($id);
            // Delete country
            $country->delete();

            DB::commit();
            Alert::success(trans('EBook/countries.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.countries.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/countries.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
