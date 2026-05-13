<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MailNotification;
use Illuminate\Support\Str;
use Auth;

class MailNotificationController extends Controller
{
    public function index()
    {
        $mails = MailNotification::latest()->get();
        return view('admin.mail_notifications.index', compact('mails'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'subject' => 'required',
            'message' => 'required',
            'dynamic_fields' => 'required',
            'status' => 'required'
        ]);

        MailNotification::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'subject' => $request->subject,
            'dynamic_fields' => $request->dynamic_fields,
            'message' => $request->message,
            'status' => $request->status,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success','Mail Notification Created');
    }

    public function update(Request $request)
    {
        $mail = MailNotification::findOrFail($request->id);

        $mail->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'subject' => $request->subject,
            'message' => $request->message,
            'dynamic_fields' => $request->dynamic_fields,
            'status' => $request->status,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success','Mail Notification Updated');
    }

    public function delete(Request $request)
    {
        MailNotification::findOrFail($request->id)->delete();

        return back()->with('success','Mail Notification Deleted');
    }
	

}