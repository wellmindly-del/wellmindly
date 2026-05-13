<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollegeNotificationController extends Controller
{
    public function index(Request $request)
    {
        $college = Auth::guard('university')->user();

        if (!$college) {
            return response()->json(['all_notifications' => []]);
        }

        return response()->json([
            'all_notifications' => $college->notifications()
                ->latest()
                ->get()
                ->map(function ($n) {
                    return [
                        'id' => $n->id,
                        'message' => $n->data['message'] ?? '',
                        'is_read' => $n->read_at !== null,
                        'created_at' => $n->created_at->diffForHumans(),
                    ];
                })
        ]);
    }

    public function markRead($id)
    {
        $college = Auth::guard('university')->user();
        $college->notifications()->where('id', $id)->first()?->markAsRead();

        return response()->json(['status' => 'ok']);
    }

    public function allNotification(Request $request,$id=null)
    {

        return view('university.allnotification');
    }
}
