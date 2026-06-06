<?php

namespace App\Http\Controllers\Admin\AudioBooks;

use App\DataTables\Admin\AudioBookDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\AudioBooks\CreateAudioBookRequest;
use App\Http\Requests\Admin\AudioBooks\UpdateAudioBookRequest;
use App\Models\AudioBook;
use App\Models\AudioBookTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class AudioBookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_audio_books|create_audio_books|update_audio_books|delete_audio_books', ['only' => ['index']]);
        $this->middleware('permission:create_audio_books', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_audio_books', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_audio_books', ['only' => ['delete']]);
    }


    /**
     * List AudioBook
     * @param AudioBookDataTable $audio_bookDataTable
     * @return mixed
     */
    public function index(AudioBookDataTable $audio_bookDataTable)
    {

        return $audio_bookDataTable->render('admin.audio_books.index');

    }

    /**
     * Create AudioBook
     *
     */
    public function create()
    {

        return view('admin.audio_books.create');
    }

    /**
     * Store AudioBook
     * @param CreateAudioBookRequest $request
     * @return RedirectResponse
     */
    public function store(CreateAudioBookRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $audio_book = AudioBook::create($request_data);

            Alert::success(trans('audio_books.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('audio_books.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit AudioBook
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var AudioBook $audio_book */
        $audio_book = AudioBook::find($id);


        if (empty($audio_book)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('audio_books.index'));
        }
        return view('admin.audio_books.edit', compact('audio_book'));
    }

    /**
     * Update AudioBook
     * @param $id
     * @param UpdateAudioBookRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateAudioBookRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var AudioBook $audio_book */
            $audio_book = AudioBook::find($id);

            if (empty($audio_book)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('audio_books.index'));
            }

            $request_data = $request->except('_token');

            $audio_book->fill($request_data);
            $audio_book->save();


            Alert::success(trans('audio_books.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('audio_books.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete AudioBook
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $audio_book = AudioBook::find($id);
            // Delete audio_book
            $audio_book->delete();

            DB::commit();
            Alert::success(trans('audio_books.plural'), __('lang.deleted_successfully'));
            return redirect()->route('audio_books.index');

        } catch (\Throwable $th) {
            Alert::error(trans('audio_books.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
