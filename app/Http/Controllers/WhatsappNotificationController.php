<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhatsappNotifications;
use Illuminate\Support\Str;
use Auth;

class WhatsappNotificationController extends Controller
{
    public function index()
    {
        $mails = WhatsappNotifications::latest()->get();
        return view('admin.whatsapp_notifications.index', compact('mails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',     
            'message' => 'required',
            'dynamic_fields' => 'required',
            'status' => 'required'
        ]);

        WhatsappNotifications::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'message' => $request->message,
            'dynamic_fields' => $request->dynamic_fields,
            'status' => $request->status,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success','Whatsapp Notification Created');
    }

    public function update(Request $request)
    {
        $mail = WhatsappNotifications::findOrFail($request->id);

        $mail->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'message' => $request->message,
            'dynamic_fields' => $request->dynamic_fields,
            'status' => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success','Whatsapp Notification Updated');
    }

    public function delete(Request $request)
    {
        WhatsappNotifications::findOrFail($request->id)->delete();

        return back()->with('success','Whatsapp Notification Deleted');
    }
	

}