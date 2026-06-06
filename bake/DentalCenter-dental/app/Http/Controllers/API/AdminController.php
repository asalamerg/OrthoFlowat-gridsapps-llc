<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\AdminResource;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getAdmins(){
        try{
            $admins = Admin::paginate(10);
            return AdminResource::collection($admins);
        }catch (\Exception $exception){
            return response()->json([
               'message' => $exception->getMessage(),
               'status' => false
            ],400);
        }
    }

    public function getAdminDetails($id){
        try{
            $admin = Admin::where('id',$id)->first();
            if($admin){
                return response()->json([
                   'data' => $admin,
                   'message' => 'success',
                   'status' => true
                ]);
            }
            return response()->json([
                'message' => 'not found',
                'status' => false
            ],404);
        }catch (\Exception $exception){
            return response()->json([
               'message' => $exception->getMessage(),
               'status' => false
            ],400);
        }
    }
}
