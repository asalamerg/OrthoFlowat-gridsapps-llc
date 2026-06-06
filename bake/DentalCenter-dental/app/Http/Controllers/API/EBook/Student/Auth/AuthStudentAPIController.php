<?php

namespace App\Http\Controllers\API\EBook\Student\Auth;


use App\Models\EBook\Student;


use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AppBaseController;
use App\Http\Resources\EBook\StudentResource;
use App\Http\Requests\API\EBook\LoginStudentAPIRequest;
use App\Http\Requests\API\EBook\UpdateStudentAPIRequest;

use App\Http\Requests\API\EBook\RegisterStudentAPIRequest;
use App\Http\Resources\LearningEnglish\SpeakLanguageResource;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Mail\PasswordResetCodeMail;
use Illuminate\Support\Facades\Mail;

class AuthStudentAPIController extends AppBaseController
{

    public function __construct()
    {

        $this->middleware('auth:api-student', ['except' => ['verifyResetCode','resetPasswordWithCode','requestResetCode','socialLogin', 'login', 'register']]);
    }


    public function login(LoginStudentAPIRequest $request)
    {


        $credentials = $request->only(['email', 'password']);

        if (!$token = auth('api-student')->attempt($credentials)) {
            return $this->makeError('Unauthorized');
        }


        //check user is IsActive
        if (!auth('api-student')->user()->is_active) {
            return $this->makeError('Student has been blocked.');
        }


        return $this->createNewToken($token);
    }


    public function register(RegisterStudentAPIRequest $request)
    {

        $student = Student::create(array_merge(
            $request->validated(),
            [
                'password' => bcrypt($request->password),
                'is_active' => true
            ]
        ));

        if (!$token = JWTAuth::fromUser($student)) {
            return $this->makeError('Unauthorized');
        }


        Auth::guard('api-student')->login($student);

        return $this->createNewToken($token);
    }


    public function logout()
    {
        auth('api-student')->logout();
        return $this->sendSuccess('Student successfully signed out');
    }

    public function getProfile()
    {
        $student = Student::with(['subscriptions', 'subscriptions.plan', 'country', 'city', 'semester', 'level', 'school_class'])->find(auth('api-student')->id());
        if (!$student)
            return $this->sendError('Student not found');

        return $this->sendResponse(new StudentResource($student), 'Student successfully retrived');
    }

    public function getMySubscription()
    {
        $student = Student::with(['subscriptions', 'subscriptions.plan', 'country', 'city', 'semester', 'level', 'school_class'])->find(auth('api-student')->id());
        if (!$student)
            return $this->sendError('Student not found');


        return $this->sendResponse($student->subscriptions, 'Student successfully retrieved');
    }

    public function subscribe()
    {
        $student = Student::with(['subscriptions', 'subscriptions.plan', 'country', 'city', 'semester', 'level', 'school_class'])->find(auth('api-student')->id());
        if (!$student)
            return $this->sendError('Student not found');

        $plan = app('rinvex.subscriptions.plan')->find(request('plan_id'));
        if (!$plan)
            return $this->sendError('Plan not found');

        $student->newSubscription('main', $plan);
        $student->refresh();

        return $this->sendResponse(new StudentResource($student), 'Student successfully subscribe');
    }

    public function updateProfile(UpdateStudentAPIRequest $request)
    {
        $student = Student::with(['subscriptions', 'subscriptions.plan', 'country', 'city', 'semester', 'level', 'school_class'])->find(auth('api-student')->id());
        if (!$student)
            return $this->sendError('Student not found');

        $student->fill($request->expect('password'));
        $student->save();

        return $this->sendResponse(new StudentResource($student), 'Student successfully updated');
    }

    public function paySubscription()
    {
        try {

            $student = auth('api-student')->user();
            if (!$student) {
                return $this->sendError('Unauthorized', 401);
            }

            $plan = app('rinvex.subscriptions.plan')->find(request('plan_id'));
            if (!$plan)
                return $this->sendError('Plan not found');

            $price_id =  $plan->price_id;

            // جهّز رابط الـ checkout وفيه user_id + price_id
            $checkoutUrl = url('/api/v1/inline-checkout') . '?plan_id='.$plan->id.'&user_id=' . $student->id . '&price_id=' . $price_id.'&success-url='.request('success-url');

            return $this->sendResponse([
                'checkout_url' => $checkoutUrl,
            ], 'Checkout URL generated successfully');
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }


    public function enrollLessons()
    {

        try {

            $student = auth('api-student')->user();
            $courses = $student->lessons()->get();


            return $this->sendResponse(
                [
                    'speakLanguage' => new SpeakLanguageResource($courses),
                ],
                __('lang.api.retrieved', ['model' => __('lessons.singular')])
            );
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }
    public function destroy()
    {

        try {

            $student = auth('api-student')->user();
            $student->delete();


            return $this->sendSuccess(__('lang.api.deleted'));
        } catch (\Exception $exception) {
            return $this->sendError($exception->getMessage());
        }
    }


    protected function createNewToken($token)
    {
        $student = Student::with(['subscriptions.plan', 'country', 'city', 'semester', 'level', 'school_class', 'parents'])->find(auth('api-student')->id());
        if (!$student)
            return $this->makeError('Unauthorized');


        /* Start for parent subscription */
        //        $parent = $student->parents->first();

        //        if (!$parent)
        //            return $this->makeError('Please set parent.');

        /* End  for parent subscription */

        //        $activeSubscriptions = $student->activeSubscriptions()->first();
        //        if (!$activeSubscriptions) {
        //            auth('api-student')->logout();
        //            return $this->makeError('The subscription has expired, please renew the subscription again');
        //        }


        $data = [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api-student')->factory()->getTTL() * 60,
            'student' => new StudentResource($student)
        ];
        return $this->sendResponse($data, 'Token Created.');
    }



    public function socialLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'provider' => 'required|in:google,facebook,apple',
            'provider_id' => 'required|string',
            'name' => 'nullable|string',
        ]);

        // تحقق إذا كان يوجد طالب بنفس provider_id
        $student = Student::where('provider', $request->provider)
            ->where('provider_id', $request->provider_id)
            ->first();

        if (!$student) {
            // تحقق إذا فيه إيميل مسجل مسبقاً بغير طريقة سوشيال
            $existingEmail = Student::where('email', $request->email)->first();
            if ($existingEmail && ($existingEmail->provider !== $request->provider || !$existingEmail->provider)) {
                return $this->makeError('This email is already registered with another login method.');
            }

            $username = $this->getUserName($request->email);
            // إنشاء حساب جديد
            $student = Student::create([
                'name' => $request->name ?? 'Unnamed Student',
                'email' => $request->email,
                'provider' => $request->provider,
                'provider_id' => $request->provider_id,
                'password' => bcrypt(Str::random(16)),
                'is_active' => true,
                'username' => $username,
            ]);
        }

        // تحقق إذا الحساب مفعل
        if (!$student->is_active) {
            return $this->makeError('Student has been blocked.');
        }

        // إصدار توكن
        $token = JWTAuth::fromUser($student);
        Auth::guard('api-student')->login($student);


        return $this->createNewToken($token);
    }

    public function getUserName($email)
    {
        $username = explode('@', $email)[0];
        $originalUsername = $username;
        $counter = 1;

        // تأكد إنه مش موجود
        while (Student::where('username', $username)->exists()) {
            $username = $originalUsername . $counter++;
        }
        return $username;
    }

    public function requestResetCode(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|exists:students,email',
    ]);

    if ($validator->fails()) {
        return $this->sendError('Invalid email.', 422);
    }

    $student = Student::where('email', $request->email)->first();

    $code = rand(100000, 999999); // Generate 6-digit code

    // Store code in cache for 10 minutes
    Cache::put('password_reset_code_' . $student->email, $code, now()->addMinutes(10));

    // Send code via email (or SMS if applicable)
    Mail::to($student->email)->send(new PasswordResetCodeMail($code));

    return $this->sendSuccess('A verification code has been sent to your email.');
}

public function verifyResetCode(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:students,email',
        'code' => 'required|numeric',
    ]);

    $storedCode = Cache::get('password_reset_code_' . $request->email);

    if (!$storedCode || $storedCode != $request->code) {
        return $this->sendError('Invalid or expired code.');
    }

    return $this->sendSuccess('Code verified successfully.');
}
public function resetPasswordWithCode(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:students,email',
        'code' => 'required|numeric',
        'password' => 'required|min:6|confirmed', // use password + password_confirmation
    ]);

    $storedCode = Cache::get('password_reset_code_' . $request->email);

    if (!$storedCode || $storedCode != $request->code) {
        return $this->sendError('Invalid or expired code.');
    }

    $student = Student::where('email', $request->email)->first();
    $student->password = Hash::make($request->password);
    $student->save();

    // Delete the code from cache after successful reset
    Cache::forget('password_reset_code_' . $request->email);

    return $this->sendSuccess('Password has been reset successfully.');
}

public function changePassword(Request $request)
{
    $request->validate([
        'old_password' => 'required',
        'new_password' => 'required|min:6|confirmed', // Must include new_password_confirmation
    ]);

    $student = auth('api-student')->user();

    if (!$student) {
        return $this->sendError('Student not authenticated');
    }

    if (!Hash::check($request->old_password, $student->password)) {
        return $this->sendError('Old password is incorrect');
    }

    $student->password = bcrypt($request->new_password);
    $student->save();

    return $this->sendSuccess('Password updated successfully');
}
}
