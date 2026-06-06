<?php

namespace App\Http\Controllers\API\Patients;

use App\Http\Controllers\AppBaseController;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class PatientAuthController extends AppBaseController
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required_without:phone|email|unique:patients,email',
            'phone' => 'required_without:email|string|unique:patients,phone',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        try {
            $patient = Patient::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
            ]);

            $token = $patient->createToken('patient_auth_token')->plainTextToken;

            return $this->sendResponse([
                'patient' => $patient,
                'token' => $token
            ], __('lang.api.retrieved', ['model' => 'Patient']));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string', // can be email or phone
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        try {
            $login = $request->login;
            
            $patient = Patient::where('email', $login)
                              ->orWhere('phone', $login)
                              ->first();

            if (!$patient || !Hash::check($request->password, $patient->password)) {
                return $this->sendError(trans('lang.api.unauthorized'));
            }

            $token = $patient->createToken('patient_auth_token')->plainTextToken;

            return $this->sendResponse([
                'patient' => $patient,
                'token' => $token
            ], __('lang.api.retrieved', ['model' => 'Patient']));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->sendSuccess(trans('lang.api.user_logout'));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }

    public function profile(Request $request)
    {
        try {
            $patient = $request->user();
            return $this->sendResponse($patient, __('lang.api.retrieved', ['model' => 'Patient']));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
}
