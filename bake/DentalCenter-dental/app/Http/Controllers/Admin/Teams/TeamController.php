<?php

namespace App\Http\Controllers\Admin\Teams;

use App\DataTables\Admin\TeamDataTable;
use App\Http\Controllers\Controller;

use App\Http\Requests\Admin\Teams\CreateTeamRequest;
use App\Http\Requests\Admin\Teams\UpdateTeamRequest;
use App\Models\Team;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TeamController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_teams|create_teams|update_teams|delete_teams', ['only' => ['index']]);
        $this->middleware('permission:create_teams', ['only' => ['create', 'store']]);
        $this->middleware('permission:update_teams', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete_teams', ['only' => ['delete']]);
    }


    /**
     * List Investor
     * @param TeamDataTable $teamDataTable
     * @return mixed
     */
    public function index(TeamDataTable $teamDataTable)
    {

        return $teamDataTable->render('admin.teams.index');

    }

    /**
     * Create Investor
     *
     */
    public function create()
    {

        return view('admin.teams.create');
    }

    /**
     * Store Investor
     * @param CreateTeamRequest $request
     * @return RedirectResponse
     */
    public function store(CreateTeamRequest $request)
    {
        try {
            DB::beginTransaction();
            $request_data = $request->except(['_token']);
            // Store Data
            $team = Team::create($request_data);
            Alert::success(trans('teams.plural'), __('lang.added_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            DB::rollBack();
            Alert::error(trans('teams.plural'), $exception->getMessage());
            return redirect()->back();
        }


    }

    /**
     * Edit Investor
     * @param $id
     * @return Factory|View|RedirectResponse|Redirector
     */
    public function edit($id)
    {
        /** @var Team $Team */
        $team = Team::find($id);


        if (empty($team)) {
            session()->flash('error', __('lang.not_found'));
            return redirect(route('teams.index'));
        }
        return view('admin.teams.edit', compact('team'));
    }

    /**
     * Update Investor
     * @param $id
     * @param UpdateTeamRequest $request
     * @return RedirectResponse
     *
     */
    public function update($id, UpdateTeamRequest $request)
    {
        try {
            DB::beginTransaction();
            /** @var team $team */
            $team = Team::find($id);

            if (empty($team)) {
                session()->flash('error', __('lang.not_found'));

                return redirect()->back();
            }

            $request_data = $request->except(['_token']);


            $team->fill($request_data);
            $team->save();

            Alert::success(trans('teams.plural'), __('lang.updated_successfully'));
            // Commit And Redirect on index with Success Message
            DB::commit();

            return redirect()->back();

        } catch (\Exception $exception) {
            // Rollback & Return Error Message
            Alert::error(trans('teams.plural'), $exception->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

    /**
     * Delete team
     * @param $id
     * @return RedirectResponse
     */
    public function destroy($id)
    {
        DB::beginTransaction();
        try {

            $team = Team::find($id);
            // Delete Team
            $team->delete();

            DB::commit();
            Alert::success(trans('teams.plural'), __('lang.deleted_successfully'));
            return redirect()->route('teams.index');

        } catch (\Throwable $th) {
            Alert::error(trans('teams.plural'), $th->getMessage());

            DB::rollBack();
            return redirect()->back();
        }
    }

}
