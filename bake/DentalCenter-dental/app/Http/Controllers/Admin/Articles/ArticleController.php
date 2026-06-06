<?php

namespace App\Http\Controllers\Admin\Articles;

use App\DataTables\Admin\ArticleDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Articles\CreateArticleRequest;
use App\Http\Requests\Admin\Articles\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
         $this->middleware('permission:read_articles|create_articles|update_articles|delete_articles', ['only' => ['index']]);
         $this->middleware('permission:create_articles', ['only' => ['create', 'store']]);
         $this->middleware('permission:update_articles', ['only' => ['edit', 'update']]);
         $this->middleware('permission:delete_articles', ['only' => ['delete']]);
    }


    /**
     * List
     * @param ArticleDataTable $articleDataTable
     * @return mixed
     */
    public function index(ArticleDataTable $articleDataTable)
    {

        return $articleDataTable->render('admin.articles.index');

    }

    /**
     * Create
     *
     */
    public function create()
    {

        return view('admin.articles.create');
    }

    /**
     * Store
     * @param CreateArticleRequest $request
     * @return RedirectResponse
     */
    public function store(CreateArticleRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');


            // Store Data
            $article = Article::create($request_data);
            Alert::success(trans('articles.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('articles.plural'), $exception->getMessage());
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
        /** @var Article $article */
        $article = Article::find($id);


        if (empty($article)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('articles.index'));
        }
        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Update
     * @param $id
     * @param UpdateArticleRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateArticleRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Article $article */
            $article = Article::find($id);

            if (empty($article)) {
                session()->flash('error', __('lang.not_found'));

                 return redirect()->back();
            }

            $request_data = $request->except('_token');

            $article->fill($request_data);
            $article->save();

            Alert::success(trans('articles.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('articles.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Article
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $article = Article::find($id);
            // Delete article
            $article->delete();

            DB::commit();
            Alert::success(trans('articles.plural'), __('lang.deleted_successfully'));
            return redirect()->route('articles.index');

        } catch (\Throwable $th) {
            Alert::error(trans('articles.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
