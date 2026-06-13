<?php

namespace App\Http\Controllers\API\Patients;

use App\Http\Controllers\AppBaseController;
use App\Mail\PatientActivationMail;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PatientAuthController extends AppBaseController
{
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'nullable|email|unique:patients,email',
            'phone'    => 'required|string|unique:patients,phone',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 422);
        }

        try {
            $patient = Patient::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'status'   => 'pending',
            ]);

            $token = $patient->generateActivationToken();

            if ($patient->email) {
                $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
                $activationUrl = $frontendUrl . '/' . (app()->getLocale() === 'ar' ? 'ar' : 'en')
                    . '/patient-portal/activate?token=' . $token . '&email=' . urlencode($patient->email);

                Mail::to($patient->email)->send(new PatientActivationMail($patient, $activationUrl));
            }

            return $this->sendResponse([
                'patient' => $patient->fresh()->makeHidden(['activation_token', 'activation_token_expires_at']),
                'token'   => null,
                'message' => __('lang.api.registration_success'),
            ], __('lang.api.registration_success'));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 422);
        }

        try {
            $login = $request->login;

            $patient = Patient::where('email', $login)
                              ->orWhere('phone', $login)
                              ->first();

            if (!$patient || !Hash::check($request->password, $patient->password)) {
                return $this->sendError(trans('lang.api.unauthorized'), 401);
            }

            if ($patient->isPending()) {
                return $this->sendError(trans('lang.api.activation_pending'), 403);
            }

            if ($patient->isRejected()) {
                return $this->sendError(trans('lang.api.activation_rejected'), 403);
            }

            $token = $patient->createToken('patient_auth_token')->plainTextToken;

            return $this->sendResponse([
                'patient' => $patient->fresh()->makeHidden(['activation_token', 'activation_token_expires_at']),
                'token'   => $token,
            ], __('lang.api.retrieved', ['model' => 'Patient']));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }

    public function activate(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string|size:64',
            'email' => 'required|email|exists:patients,email',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 422);
        }

        try {
            $patient = Patient::where('email', $request->email)->first();

            if (!$patient) {
                return $this->sendError(trans('lang.api.patient_not_found'), 404);
            }

            if ($patient->isActive()) {
                return $this->sendResponse([
                    'activated' => true,
                    'message'   => trans('lang.api.already_activated'),
                ], trans('lang.api.already_activated'));
            }

            if (!$patient->hasValidActivationToken($request->token)) {
                return $this->sendError(trans('lang.api.invalid_activation_token'), 400);
            }

            $patient->activate();

            return $this->sendResponse([
                'activated' => true,
                'message'   => trans('lang.api.activation_success'),
            ], trans('lang.api.activation_success'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }

    public function resendActivation(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:patients,email',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()->first(), 422);
        }

        try {
            $patient = Patient::where('email', $request->email)->first();

            if (!$patient) {
                return $this->sendError(trans('lang.api.patient_not_found'), 404);
            }

            if ($patient->isActive()) {
                return $this->sendResponse([
                    'sent'    => false,
                    'message' => trans('lang.api.already_activated'),
                ], trans('lang.api.already_activated'));
            }

            $token = $patient->generateActivationToken();
            $frontendUrl = config('app.frontend_url', 'http://localhost:3000');
            $activationUrl = $frontendUrl . '/' . (app()->getLocale() === 'ar' ? 'ar' : 'en')
                . '/patient-portal/activate?token=' . $token . '&email=' . urlencode($patient->email);

            Mail::to($patient->email)->send(new PatientActivationMail($patient, $activationUrl));

            return $this->sendResponse([
                'sent'    => true,
                'message' => trans('lang.api.activation_resent'),
            ], trans('lang.api.activation_resent'));

        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $request->user()->currentAccessToken()->delete();
            return $this->sendSuccess(trans('lang.api.user_logout'));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }

    public function profile(Request $request): JsonResponse
    {
        try {
            $patient = $request->user();
            return $this->sendResponse(
                $patient->makeHidden(['activation_token', 'activation_token_expires_at']),
                __('lang.api.retrieved', ['model' => 'Patient'])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage(), 500);
        }
    }
}
