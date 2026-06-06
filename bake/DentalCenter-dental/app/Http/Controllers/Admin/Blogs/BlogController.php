<?php

namespace App\Http\Controllers\Admin\Blogs;

use App\DataTables\Admin\BlogDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Blogs\CreateBlogRequest;
use App\Http\Requests\Admin\Blogs\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\BlogTranslation;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_blogs|create_blogs|update_blogs|delete_blogs', ['only' => ['index']]);
        $this->middleware('permission:create_blogs', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_blogs', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_blogs', ['only' => ['delete']]);
    }


    /**
     * List Blog
     * @param BlogDataTable $blogDataTable
     * @return mixed
     */
    public function index(BlogDataTable $blogDataTable)
    {

        return $blogDataTable->render('admin.blogs.index');

    }

    /**
     * Create Blog
     *
     */
    public function create()
    {

        return view('admin.blogs.create');
    }

    /**
     * Store Blog
     * @param CreateBlogRequest $request
     * @return RedirectResponse
     */
    public function store(CreateBlogRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token','tags']);

            // Store Data
            $blog = Blog::create($request_data);
            //insert  tags
            if ($request->has('tags') && !empty($request->tags)) {
                $blog->syncTags(explode(",", $request->tags));
            }
            Alert::success(trans('blogs.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('blogs.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Blog
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Blog $blog */
        $blog = Blog::find($id);


        if (empty($blog)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('blogs.index'));
        }
        return view('admin.blogs.edit', compact('blog'));
    }

    /**
     * Update Blog
     * @param $id
     * @param UpdateBlogRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateBlogRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var Blog $blog */
            $blog = Blog::find($id);

            if (empty($blog)) {
                session()->flash('error', __('lang.not_found'));
                return redirect(route('blogs.index'));
            }

            $request_data = $request->except('_token');

            $blog->fill($request_data);
            $blog->save();


            Alert::success(trans('blogs.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();
        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('blogs.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete Blog
     * @param $id
     * @return RedirectResponse
     */

    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $blog = Blog::find($id);
            // Delete blog
            $blog->delete();

            DB::commit();
            Alert::success(trans('blogs.plural'), __('lang.deleted_successfully'));
            return redirect()->route('blogs.index');

        } catch (\Throwable $th) {
            Alert::error(trans('blogs.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
