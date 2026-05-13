<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\ContactUs;
use App\Models\User;
use App\Notifications\NewContactNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

 
class ContactController extends Controller
{
//     public function store(ContactRequest $request)
//     {
//          $data = ContactUs::create($request->validated());

//     // Email Notification
//     //Mail::raw("New Contact Message:\n\nName: {$data->name}\nEmail: {$data->email}\nPhone: {$data->phone}\n\nMessage:\n{$data->message}", function($msg) {
//        // $msg->to('anshpatel00222@gmail.com')
//        //      ->subject('New Contact Form Submission'); 
//    // });
	 
// 	  Mail::to(get_site_data_info('contact_email'))->send(new ContactMail($data));
	  
// 	   // 2. Notification to Admin
//     $admin = User::where('role', 'admin')->first(); // jiska role admin hai
//     if ($admin) {
//         $admin->notify(new NewContactNotification($data));
//     }

//     if ($request->ajax()) {
//     return response()->json([
//         'status' => 'success',
//         'message' => 'Your message has been submitted successfully!'
//     ]);
// }

//     return back()->with('success', 'Your message has been submitted successfully!');
//     }

public function store(ContactRequest $request)
{
    try {

        $data = ContactUs::create($request->validated());

        // Send Mail
        Mail::to(get_site_data_info('contact_email'))
            ->send(new ContactMail($data));

        // Admin Notification
        $admin = User::where('role', 'admin')->first();

        if ($admin) {
            $admin->notify(new NewContactNotification($data));
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Your message has been submitted successfully!'
        ]);

    } catch (\Exception $e) {

        \Log::error($e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong'
        ], 500);
    }
}
	
	 // Contact list
    public function index()
    {
        $contacts = ContactUs::orderBy('id', 'DESC')->paginate(10);
        return view('admin.contacts.index', compact('contacts'));
    }

    // View single contact
    public function show($id)
    {
        $contact = ContactUs::findOrFail($id);
        return view('admin.contacts.show', compact('contact'));
    }

    // Delete contact
    public function destroy($id)
    {
        ContactUs::findOrFail($id)->delete();
        return back()->with('success', 'Contact message deleted successfully!');
    }
}
