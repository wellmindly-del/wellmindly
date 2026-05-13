<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\College;
use App\Mail\UniversityOtpMail;


class UniversityAuthController extends Controller
{
    // Show login form
public function showLoginForm()
{
    if (Auth::guard('university')->check()) {
        return redirect()->route('university.dashboard');
    }

    return view('university.auth.login');
}


    // Handle login
    public function login(Request $request) 
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'official_email' => $request->email,
            'password' => $request->password,
        ];

        // if (Auth::guard('university')->attempt($credentials)) {
            // $college = Auth::guard('university')->user();
			
			        // 🚫 College inactive
        // if ($college->college_status !== 'Active') {
            // Auth::guard('university')->logout();

            // return back()->withErrors([
                // 'email' => 'Your college account is inactive. Please contact support.'
            // ]);
        // }

            // return redirect()->route('university.dashboard');
        // }
		
		
		if (Auth::guard('university')->attempt($credentials)) {

    $college = Auth::guard('university')->user();

    if ($college->two_factor_enabled) {

        $otp = rand(100000, 999999);

        $college->update([
            'two_factor_otp' => $otp,
            'two_factor_otp_expires_at' => now()->addMinutes(5),
        ]);

        Mail::to($college->official_email)->send(
            new UniversityOtpMail($otp)
        );

        Auth::guard('university')->logout();

        session([
            '2fa_college_id' => $college->id
        ]);

        return redirect()->route('university.otp.form');
    }

    return redirect()->route('university.dashboard');
}


        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    // Logout
public function logout()
{
    // 🚨 Explicitly logout from university guard
    Auth::guard('university')->logout();

    // 🚨 Regenerate session to remove all old session data
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('university.login')->with('success', 'Logged out successfully');
}

public function verifyOtp(Request $request)
{
    $request->validate(['otp' => 'required']);

    $college = College::find(session('2fa_college_id'));

    if (
        $college &&
        $college->two_factor_otp === $request->otp &&
        now()->lt($college->two_factor_otp_expires_at)
    ) {
        Auth::guard('university')->login($college);

        $college->update([
            'two_factor_otp' => null,
            'two_factor_otp_expires_at' => null
        ]);

        session()->forget('2fa_college_id');

        return redirect()->route('university.dashboard');
    }

    return back()->withErrors(['otp' => 'Invalid or expired OTP']);
}

public function resendOtp()
{
    $collegeId = session('2fa_college_id');

    if (!$collegeId) {
        return redirect()->route('university.login')
            ->withErrors(['error' => 'Session expired. Please login again.']);
    }

    $college = College::find($collegeId);

    if (!$college) {
        return redirect()->route('university.login');
    }

    // 🔐 Generate new OTP
    $otp = rand(100000, 999999);

    $college->update([
        'two_factor_otp' => $otp,
        'two_factor_otp_expires_at' => now()->addMinutes(5),
    ]);

    // 📧 Send email
    Mail::to($college->official_email)
        ->send(new UniversityOtpMail($otp));

    return back()->with('success', 'A new OTP has been sent to your email.');
}



}
