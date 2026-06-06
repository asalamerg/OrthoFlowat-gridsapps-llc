<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\Admin\BlogDataTable;
use App\DataTables\Admin\FCMDataTable;
use App\Http\Controllers\Controller;
use App\Models\FcmNotification;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class FCMNotificationController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_fcm_notify|create_fcm_notify', ['only' => ['index']]);
        $this->middleware('permission:create_fcm_notify', ['only' => ['SendNotify']]);

    }

    public function index(FCMDataTable $fcmDataTable){
        try{
            return $fcmDataTable->render('admin.notifications.fcm.send');
            return view('admin.notifications.fcm.send');
        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }

    public function SendNotify(Request $request){

        FcmNotification::create($request->only(['title','body','date','type','item_type_id']));

        foreach (User::pluck('remember_token')->toArray() as $key => $user_device_token) {
            try {
                if ($user_device_token != null) {
                    $request->device_token = $user_device_token;
                    $request->title = $request->title;
                    $request->text = $request->body;

                    $request->type = $request->type;
                    $request->id = $request->item_type_id;
                    $request->image_url = $request->image?$request->image:null;
                    $request->user_id = 1;
                    $request->date = $request->date;
                    sendFirebaseNotification($request);
                }
            } catch (\Exception $e) {
//                dd($e);
            }
        }

        Alert::success("FCM send successfully !!");
        return redirect()->back();
    }
}
