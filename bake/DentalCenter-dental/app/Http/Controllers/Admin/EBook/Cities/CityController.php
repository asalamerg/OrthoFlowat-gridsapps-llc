<?php

namespace App\Http\Controllers\Admin\EBook\Cities;

use App\DataTables\Admin\EBook\CityDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Cities\CreateCityRequest;
use App\Http\Requests\Admin\EBook\Cities\UpdateCityRequest;
use App\Models\EBook\City;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class CityController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_cities|create_e_books_cities|update_e_books_cities|delete_e_books_cities', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_cities', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_cities', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_cities', ['only' => ['delete']]);
    }


    /**
     * List
     * @param CityDataTable $cityDataTable
     * @return mixed
     */
    public function index(CityDataTable $cityDataTable)
    {

        return $cityDataTable->render('admin.e-books.cities.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.cities.create');
    }

    /**
     * Store
     * @param CreateCityRequest $request
     * @return RedirectResponse
     */
    public function store(CreateCityRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $city = City::create($request_data);

            Alert::success(trans('EBook/cities.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/cities.plural'), $exception->getMessage());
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
        /** @var City $city */
        $city = City::find($id);


        if (empty($city)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.cities.index'));
        }
        return view('admin.e-books.cities.edit', compact('city'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateCityRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateCityRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var City $city */
            $city = City::find($id);

            if (empty($city)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.cities.index'));
            }

            $request_data = $request->except('_token');

            $city->fill($request_data);
            $city->save();


            Alert::success(trans('EBook/cities.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/cities.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete City
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $city = City::find($id);
            // Delete city
            $city->delete();

            DB::commit();
            Alert::success(trans('EBook/cities.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.cities.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/cities.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }
    public function ajax_get_city($id)
    {

        $cities = City::where('country_id', $id)->listsTranslations('title')->pluck('title', 'id')->toArray();

        return view('admin.e-books.includes.ajax_options', ['data' => $cities, 'name' => 'city_id', 'placeholder' => '']);
    }

}
