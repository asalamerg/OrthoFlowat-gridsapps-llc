<?php

namespace App\Http\Controllers\Admin\EBook\Units;

use App\DataTables\Admin\EBook\UnitDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Units\CreateUnitRequest;
use App\Http\Requests\Admin\EBook\Units\UpdateUnitRequest;
use App\Models\EBook\Book;
use App\Models\EBook\Unit;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_units|create_e_books_units|update_e_books_units|delete_e_books_units', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_units', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_units', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_units', ['only' => ['delete']]);

        if (!(\request('book_id') && Book::find(\request('book_id'))))
            abort(404);


    }


    /**
     * List
     * @param UnitDataTable $unitDataTable
     * @return mixed
     */
    public function index(UnitDataTable $unitDataTable)
    {
        $book_id=request('book_id');
        $book = Book::find($book_id);
        return $unitDataTable->render('admin.e-books.units.index',compact('book'));

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.units.create');
    }

    /**
     * Store
     * @param CreateUnitRequest $request
     * @return RedirectResponse
     */
    public function store(CreateUnitRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $unit = Unit::create($request_data);

            Alert::success(trans('EBook/units.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/units.plural'), $exception->getMessage());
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
        /** @var Unit $unit */
        $unit = Unit::where('book_id', request('book_id'))->find($id);


        if (empty($unit)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.units.index',['book_id' => \request('book_id')]));
        }
        return view('admin.e-books.units.edit', compact('unit'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateUnitRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateUnitRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Unit $unit */
            $unit = Unit::find($id);

            if (empty($unit)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.units.index',['book_id' => \request('book_id')]));
            }

            $request_data = $request->except('_token');

            $unit->fill($request_data);
            $unit->save();


            Alert::success(trans('EBook/units.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/units.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Unit
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $unit = Unit::find($id);
            // Delete unit
            $unit->delete();

            DB::commit();
            Alert::success(trans('EBook/units.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.units.index',['book_id' => \request('book_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/units.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
