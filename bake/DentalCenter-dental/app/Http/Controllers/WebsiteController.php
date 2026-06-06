<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
use RealRashid\SweetAlert\Facades\Alert;

class WebsiteController extends Controller
{
    public function Website(){
        try{
            $agent = new Agent();
            if ( $agent->isDesktop() == true )
            {
                $device_name = 'Desktop';
            }elseif($agent->isTablet() == true){
                $device_name = 'Tablet';
            }elseif($agent->isMobile() == true){
                $device_name = 'Mobile';
            }
            if(Visitor::where('visit_device',$device_name)->
            where('visit_browser',$agent->browser())
            ->where('visit_ip',$_SERVER['REMOTE_ADDR'])->exists()){
                dd('welocme again');
            }
            $visitCreate = \App\Models\Visitor::create([
                'visit_device' => $device_name,
                'visit_browser' => $agent->browser(),
                'visit_lang' => $_SERVER['HTTP_ACCEPT_LANGUAGE'],
                'visit_ip' => $_SERVER['REMOTE_ADDR'],
            ]);
            dd('done');
        }catch (\Exception $exception){
            Alert::error('error message',$exception->getMessage());
            return redirect()->back();
        }
    }
}
