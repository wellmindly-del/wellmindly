<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\College;
use App\Models\UniversityPasswordOtp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UniversityForgotPasswordController extends Controller
{
    // 1️⃣ Show Forgot Password Form
    public function showForgotForm() {
        return view('university.auth.forgot-password');
    }

    // 2️⃣ Send OTP
    public function sendOtp(Request $request)
    {
		
	

$request->validate([
    'email' => 'required|email|exists:colleges,alternate_email', 
]);



        $otp = rand(100000, 999999);

        UniversityPasswordOtp::updateOrCreate(
            ['email' => $request->email],  
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10)
            ]
        );
		

      Mail::send('emails.forgot_otp', [
    'otp'  => $otp,
    'name' => $user->name ?? 'User'
], function ($message) use ($request) {
    $message->to($request->email)
            ->subject('University Password Reset OTP');
});

        return redirect()->route('university.verify-otp')->with('email', $request->email)
            ->with('success', 'OTP sent to your email.');
			
			 
    }

    // 3️⃣ Show OTP Form
    public function showOtpForm(Request $request) {
        $email = session('email');
        return view('university.auth.verify-otp', compact('email'));
    }
 
    // 4️⃣ Verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $record = UniversityPasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        return redirect()->route('university.reset-password')->with('email', $request->email);
    }

    // 5️⃣ Show Reset Password Form
    public function showResetForm(Request $request) {
        $email = session('email');
        return view('university.auth.reset-password', compact('email'));
    }

    // 6️⃣ Reset Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed'
        ]);

        College::where('official_email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        UniversityPasswordOtp::where('email', $request->email)->delete();

        return redirect()->route('university.login')->with('success', 'Password reset successfully.');
    }
}
