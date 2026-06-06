<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Resources\TicketResource;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function getAllTickets(){
        try{
            $tickets = SupportTicket::paginate(10);
            return TicketResource::collection(SupportTicket::with('user')->paginate(10));
        }catch (\Exception $exception){
            return response()->json([
               'message' => $exception->getMessage(),
               'status' => false
            ],400);
        }
    }

    public function getTicketDetails($id){
        try{
            $ticket = SupportTicket::where('id',$id)->first();
            if($ticket){
                return response()->json([
                   'data' => $ticket,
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

    public function getTicketsOpen(){
        try{
            $openTickets = SupportTicket::where('status','open')->get();
            return TicketResource::collection(SupportTicket::with('user')->where('status','open')->paginate(10));
        }catch (\Exception $exception){
            return response()->json([
               'message' => $exception->getMessage(),
               'status' => false
            ],400);
        }
    }

    public function getTicketsClose(){
        try{
            $closeTickets = SupportTicket::where('status','close')->get();
            return TicketResource::collection(SupportTicket::with('user')->where('status','close')->paginate(10));
        }catch (\Exception $exception){
            return response()->json([
                'message' => $exception->getMessage(),
                'status' => false
            ],400);
        }
    }
}
