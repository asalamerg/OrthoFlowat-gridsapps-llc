<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\AppBaseController;
use App\Http\Requests\API\Auth\login;
use App\Http\Requests\API\Auth\register;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends AppBaseController
{

    public function __construct()
    {
        $this->middleware('auth:sanctum', ['only' => ['logout']]);
    }

    public function getUsers()
    {
        try {
            $users = User::paginate(10);

            $users_resources = UserResource::collection($users)->response()->getData(true);

            return $this->sendResponse(
                $this->formatDataAPI('users', $users_resources),
                __('lang.api.retrieved', ['model' => __('users.plural')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function getUserDetails($id)
    {
        try {
            $user = User::where('id', $id)->first();
            if (empty($user)) {
                return $this->sendError(
                    __('lang.api.not_found', ['model' => __('users.singular')])
                );
            }
            return $this->sendResponse(
                new UserResource($user),
                __('lang.api.retrieved', ['model' => __('users.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function register(register $request)
    {
        try {
            $request->validated();
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
            ]);
            // create token
            $token = $user->createToken('myapp')->plainTextToken;
            // return response
            return $this->sendResponse(
                [
                    'token' => $token,
                    'user' => new UserResource($user),
                ],
                __('lang.api.retrieved', ['model' => __('users.singular')])
            );

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function login(login $request)
    {
        try {
            $request->validated();
            // check email
            $user = User::where('email', $request->email)
                ->first();
            // check password
            if (!$user || !Hash::check($request->password, $user->password)) {

                return $this->sendError(trans('lang.api.unauthorized'));
            }
            // create token
            $token = $user->createToken('myapp')->plainTextToken;
            return $this->sendResponse(
                [
                    'token' => $token,
                    'user' => new UserResource($user),
                ],
                __('lang.api.retrieved', ['model' => __('users.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());

        }
    }

    public function logout()
    {

        request()->user()->tokens()->delete();
        return $this->sendSuccess(trans('lang.api.user_logout'));

    }

}
