<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Resources\TeamResource;
use App\Models\Team;


class TeamController extends AppBaseController
{
    public function getAllTeams()
    {
        try {
            $teams = Team::paginate(10);
            $teams_resources = TeamResource::collection($teams)->response()->getData(true);


            return $this->sendResponse(
                $this->formatDataAPI('teams', $teams_resources),
                __('lang.api.retrieved', ['model' => __('teams.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function getTeamDetails($id)
    {
        try {
            /** @var  Team $page */
            $page = Team::find($id);

            if (empty($page)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('teams.singular')])
                );
            }
            return $this->sendResponse(
                new TeamResource($page),
                __('lang.api.retrieved', ['model' => __('teams.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

}
