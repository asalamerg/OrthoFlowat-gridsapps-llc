<?php

namespace App\Http\Controllers\Admin\EBook\PageSections;

use App\DataTables\Admin\EBook\PageSectionDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\EBook\PageSections\CreatePageSectionRequest;
use App\Http\Requests\Admin\EBook\PageSections\UpdatePageSectionRequest;
use App\Models\EBook\BookPage;
use App\Models\EBook\PageSection;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class PageSectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_e_books_page_sections|create_e_books_page_sections|update_e_books_page_sections|delete_e_books_page_sections', ['only' => ['index']]);
        $this->middleware('permission:create_e_books_page_sections', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_e_books_page_sections', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_e_books_page_sections', ['only' => ['delete']]);
        if (!(\request('book_page_id') && BookPage::find(\request('book_page_id'))))
           abort(404);
    }


    /**
     * List
     * @param PageSectionDataTable $page_sectionDataTable
     * @return mixed
     */
    public function index(PageSectionDataTable $page_sectionDataTable)
    {
        $book_page_id = \request('book_page_id');
        $book_page = BookPage::find($book_page_id);
        return $page_sectionDataTable->render('admin.e-books.page_sections.index',['book_page_id' => request('book_page_id')],compact('book_page'));

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.e-books.page_sections.create');
    }

    /**
     * Store
     * @param CreatePageSectionRequest $request
     * @return RedirectResponse
     */
    public function store(CreatePageSectionRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $page_section = PageSection::create($request_data);

            Alert::success(trans('EBook/page_sections.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('EBook/page_sections.plural'), $exception->getMessage());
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
        /** @var PageSection $page_section */
        $page_section = PageSection::find($id);


        if (empty($page_section)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('e-books.page_sections.index',['book_page_id' => request('book_page_id')]));
        }
        return view('admin.e-books.page_sections.edit', compact('page_section'));
    }

    /**
     * Update
     * @param $id
     * @param UpdatePageSectionRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdatePageSectionRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var PageSection $page_section */
            $page_section = PageSection::find($id);

            if (empty($page_section)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('e-books.page_sections.index',['book_page_id' => request('book_page_id')]));
            }

            $request_data = $request->except('_token');

            $page_section->fill($request_data);
            $page_section->save();


            Alert::success(trans('EBook/page_sections.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('EBook/page_sections.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete PageSection
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $page_section = PageSection::find($id);
            // Delete page_section
            $page_section->delete();

            DB::commit();
            Alert::success(trans('EBook/page_sections.plural'), __('lang.deleted_successfully'));
            return redirect()->route('e-books.page_sections.index',['book_page_id' => request('book_page_id')]);

        } catch (\Throwable $th) {
            Alert::error(trans('EBook/page_sections.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
