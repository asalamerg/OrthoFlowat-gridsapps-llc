<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class NotificationController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:read_notify|create_notify', ['only' => ['index']]);
        $this->middleware('permission:create_notify', ['only' => ['SendNotify']]);

    }

    public function index(){
        try{
            return view('admin.notifications.send');
        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }

    public function SendNotify(Request $request){
        $details = [
            'subject' => $request->subject,
            'title' => $request->title,
            'message' => $request->message,
            'email' => $request->email
        ];

        $job = (new \App\Jobs\SendQueueEmail($details))
            ->delay(now()->addSeconds(2));

        dispatch($job);
        Alert::success("Mail send successfully !!");
        return redirect()->back();
    }
}
