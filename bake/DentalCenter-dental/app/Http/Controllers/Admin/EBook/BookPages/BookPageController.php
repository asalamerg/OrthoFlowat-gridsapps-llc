<?php

namespace App\Http\Controllers\Admin\EBook\BookPages;

use App\DataTables\Admin\EBook\BookPageDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\BookPages\CreateBookPageRequest;
use App\Http\Requests\Admin\EBook\BookPages\UpdateBookPageRequest;
use App\Models\EBook\BookPage;
use App\Models\EBook\Lesson;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BookPageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_book_pages|create_e_books_book_pages|update_e_books_book_pages|delete_e_books_book_pages', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_book_pages', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_book_pages', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_book_pages', ['only' => ['delete']]);
        if (!(\request('lesson_id') && Lesson::find(\request('lesson_id'))))
            abort(404);
    }


    /**
     * List
     * @param BookPageDataTable $book_pageDataTable
     * @return mixed
     */
    public function index(BookPageDataTable $book_pageDataTable)
    {
        $lesson_id = \request('lesson_id');
        $lesson = Lesson::find($lesson_id);

        return $book_pageDataTable->render('admin.e-books.book_pages.index',['lesson_id' => request('lesson_id')],compact('lesson'));

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.book_pages.create');
    }

    /**
     * Store
     * @param CreateBookPageRequest $request
     * @return RedirectResponse
     */
    public function store(CreateBookPageRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $book_page = BookPage::create($request_data);

            Alert::success(trans('EBook/book_pages.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/book_pages.plural'), $exception->getMessage());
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
        /** @var BookPage $book_page */
        $book_page = BookPage::find($id);


        if (empty($book_page)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.book_pages.index',['lesson_id' => request('lesson_id')]));
        }
        return view('admin.e-books.book_pages.edit', compact('book_page'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateBookPageRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBookPageRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var BookPage $book_page */
            $book_page = BookPage::find($id);

            if (empty($book_page)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.book_pages.index',['lesson_id' => request('lesson_id')]));
            }

            $request_data = $request->except('_token');

            $book_page->fill($request_data);
            $book_page->save();


            Alert::success(trans('EBook/book_pages.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/book_pages.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete BookPage
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $book_page = BookPage::find($id);
            // Delete book_page
            $book_page->delete();

            DB::commit();
            Alert::success(trans('EBook/book_pages.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.book_pages.index',['lesson_id' => request('lesson_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/book_pages.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
