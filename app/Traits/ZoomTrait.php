<?php

namespace App\Traits;

use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\ZoomMeeting;

trait ZoomTrait
{
    protected function getMettings($user_id=''){

    }

    protected function saveMettings($response){
      
        $zoomdata = new ZoomMeeting();
        $insertdata = [
            'user_id'   => auth()->id(),
            'meeting_id'=> $response['id'],       
            'topic'     => $response['topic'],
            'agenda'    => $response['agenda'] ?? null,
            'start_url' => $response['start_url'],
            'join_url'  => $response['join_url'],
            'password'  => $response['password'] ?? null,
            'start_time'=> date('Y-m-d H:i:s', strtotime($response['start_time'])),
            'duration'  => $response['duration'],
            'timezone'  => $response['timezone'],
            'start_time_h'  => date('H:i:s', strtotime($response['start_time'])),
            'start_date'  => date('Y-m-d', strtotime($response['start_time'])),
            'settings'  => json_encode($response['settings']),
            'status'    => $response['status'] ?? 'scheduled',
        ];

       $data =  $zoomdata->insert($insertdata);

        return true;
    }

    protected function saveMettingsAuto($response){
      
        $zoomdata = new ZoomMeeting();
        $insertdata = [
            'user_id'   => $response['user_id'],
            'booking_id'   => $response['booking_id'],
            'meeting_id'=> $response['id'],       
            'topic'     => $response['topic'],
            'agenda'    => $response['agenda'] ?? null,
            'start_url' => $response['start_url'],
            'join_url'  => $response['join_url'],
            'password'  => $response['password'] ?? null,
            'start_time'=> date('Y-m-d H:i:s', strtotime($response['start_time'])),
            'duration'  => $response['duration'],
            'timezone'  => $response['timezone'],
            'start_time_h'  => date('H:i:s', strtotime($response['start_time'])),
            'start_date'  => date('Y-m-d', strtotime($response['start_time'])),
            'settings'  => json_encode($response['settings']),
            'status'    => $response['status'] ?? 'scheduled',
        ];

       $data =  $zoomdata->insert($insertdata);

        return true;
    }

    protected function getAllMeeting($where =[]){

        if(!empty($where)){
        $data = ZoomMeeting::select('user_id','meeting_id','topic','start_url','join_url','start_time','start_time_h','start_date','password')->orderBy('start_time', 'desc')->paginate(100);
        }
        else{
          $data = ZoomMeeting::select('user_id','meeting_id','topic','start_url','join_url','start_time','start_time_h','start_date','password')->orderBy('start_time', 'desc')->paginate(100);  
        }

    
        return $data;
    }



}
