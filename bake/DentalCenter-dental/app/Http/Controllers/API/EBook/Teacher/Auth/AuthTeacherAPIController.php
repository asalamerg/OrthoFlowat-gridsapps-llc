<?php

namespace App\Http\Controllers\API\EBook\Teacher\Auth;


use App\Http\Controllers\AppBaseController;


use App\Http\Requests\API\EBook\LoginTeacherAPIRequest;
use App\Http\Resources\EBook\TeacherResource;
use App\Models\EBook\Teacher;



class AuthTeacherAPIController extends AppBaseController
{

    public function __construct()
    {

        $this->middleware('auth:api-teacher', ['except' => ['login', 'register']]);
    }


    public function login(LoginTeacherAPIRequest $request)
    {


        $credentials = $request->only(['email', 'password']);

        if (!$token = auth('api-teacher')->attempt($credentials)) {
            return $this->makeError('Unauthorized');
        }


        //check user is IsActive
        if (!auth('api-teacher')->user()->is_active) {
            return $this->makeError('Teacher has been blocked.');
        }


        return $this->sendResponse($this->createNewToken($token), 'Token Created.');


    }



    public function logout()
    {
        auth('api-teacher')->logout();
        return $this->sendSuccess('Teacher successfully signed out');

    }


    protected function createNewToken($token)
    {
        $teacher=Teacher::with(['country','city','school_classes','schools'])->find(auth('api-teacher')->id());
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api-teacher')->factory()->getTTL() * 60,
            'teacher' => new TeacherResource($teacher)
        ];

    }


}
