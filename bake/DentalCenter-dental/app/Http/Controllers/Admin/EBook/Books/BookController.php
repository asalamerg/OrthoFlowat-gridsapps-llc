<?php

namespace App\Http\Controllers\Admin\EBook\Books;

use App\DataTables\Admin\EBook\BookDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\Books\CreateBookRequest;
use App\Http\Requests\Admin\EBook\Books\UpdateBookRequest;
use App\Models\EBook\Book;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_books|create_e_books_books|update_e_books_books|delete_e_books_books', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_books', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_books', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_books', ['only' => ['delete']]);
    }


    /**
     * List
     * @param BookDataTable $bookDataTable
     * @return mixed
     */
    public function index(BookDataTable $bookDataTable)
    {

        return $bookDataTable->render('admin.e-books.books.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.books.create');
    }

    /**
     * Store
     * @param CreateBookRequest $request
     * @return RedirectResponse
     */
    public function store(CreateBookRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $book = Book::create($request_data);

            Alert::success(trans('EBook/books.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/books.plural'), $exception->getMessage());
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
        /** @var Book $book */
        $book = Book::find($id);


        if (empty($book)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.books.index'));
        }
        return view('admin.e-books.books.edit', compact('book'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateBookRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBookRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Book $book */
            $book = Book::find($id);

            if (empty($book)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.books.index'));
            }

            $request_data = $request->except('_token');

            $book->fill($request_data);
            $book->save();


            Alert::success(trans('EBook/books.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/books.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Book
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $book = Book::find($id);
            // Delete book
            $book->delete();

            DB::commit();
            Alert::success(trans('EBook/books.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.books.index');

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/books.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
