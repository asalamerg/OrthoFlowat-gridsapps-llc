<?php

namespace App\Http\Controllers\Admin\Videos;

use App\DataTables\Admin\VideoDataTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Videos\CreateVideoRequest;
use App\Http\Requests\Admin\Videos\UpdateVideoRequest;
use App\Models\Video;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;

class VideoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_videos|create_videos|update_videos|delete_videos', ['only' => ['index']]);
        $this->middleware('permission:create_videos', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_videos', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_videos', ['only' => ['delete']]);
    }

    public function index(VideoDataTable $videoDataTable)
    {
        return $videoDataTable->render('admin.videos.index');
    }

    public function create()
    {
        return view('admin.videos.create');
    }

    public function store(CreateVideoRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except('_token');
            Video::create($request_data);
            Alert::success(trans('videos.plural'), __('lang.added_successfully'));
            DB::commit();
            return redirect()->back();
        } catch (\Exception $exception) {
            DB::rollBack();
            Alert::error(trans('videos.plural'), $exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit($id)
    {
        $video = Video::find($id);
        if (empty($video)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('videos.index'));
        }
        return view('admin.videos.edit', compact('video'));
    }

    public function update($id, UpdateVideoRequest $request)
    {
        try {
            DB::beginTransaction();
            $video = Video::find($id);
            if (empty($video)) {
                session()->flash('error', __('lang.not_found'));
                return redirect()->back();
            }

            $request_data = $request->except('_token');
            $video->fill($request_data);
            $video->save();

            Alert::success(trans('videos.plural'), __('lang.updated_successfully'));
            DB::commit();
            return redirect()->back();

        } catch (\Exception $exception) {
            Alert::error(trans('videos.plural'), $exception->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $video = Video::find($id);
            $video->delete();

            DB::commit();
            Alert::success(trans('videos.plural'), __('lang.deleted_successfully'));
            return redirect()->route('videos.index');

        } catch (\Throwable $th) {
            Alert::error(trans('videos.plural'), $th->getMessage());
            DB::rollBack();
            return redirect()->back();
        }
    }
}
