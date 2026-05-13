<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\ForgotPasswordOtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    // Step 1: show email + role form
    public function showEmailRoleForm()
    {
        return view('forgetpassword.forgetpassword');
    }

    // Step 1 POST: find user, send OTP, redirect to OTP page
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'role'  => 'required|string'
        ]);

        $email = $request->email;
        $role  = $request->role;

        $user = User::where('email', $email)->where('role', $role)->first();

        if (! $user) {
            return back()->withInput()->withErrors(['email' => 'No account found for this email and role.']);
        }

        // Generate OTP and store in session with expiry
        $otp = random_int(100000, 999999);
        Session::put('fp_reset_email', $user->email);
        Session::put('fp_reset_role', $user->role);
        Session::put('fp_reset_otp', $otp);
        Session::put('fp_otp_expires_at', Carbon::now()->addMinutes(5)->toISOString());
        Session::put('fp_last_otp_sent_at', Carbon::now()->toISOString());

        // Send OTP email
        try {
            Mail::to($user->email)->send(new ForgotPasswordOtpMail($user, $otp));
        } catch (\Exception $e) {
            Log::error('OTP send failed: ' . $e->getMessage());
            return back()->withInput()->withErrors(['email' => 'Failed to send OTP. Try again later.']);
        }

        return redirect()->route('forgetpassword.otp.form')
            ->with('status', 'OTP sent to your email (valid 5 minutes).');
    }

    // Step 2: show OTP form
    public function showOtpForm()
    {
        if (! Session::has('fp_reset_email')) {
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'Please enter your email and role first.']);
        }

        $expiresAt = Session::get('fp_otp_expires_at');
        $remainingSeconds = $expiresAt
            ? (int) Carbon::now()->diffInSeconds(Carbon::parse($expiresAt), false)
            : 0;
        $remainingSeconds = max(0, $remainingSeconds);

        return view('forgetpassword.forgetpasswordotp', [
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    // Step 2 POST: verify OTP
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $storedOtp   = Session::get('fp_reset_otp');
        $storedEmail = Session::get('fp_reset_email');
        $expiresAt   = Session::get('fp_otp_expires_at');

        if (! $storedOtp || ! $storedEmail) {
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'No OTP session found. Please start again.']);
        }

        if (Carbon::now()->greaterThan(Carbon::parse($expiresAt))) {
            Session::forget(['fp_reset_email', 'fp_reset_role', 'fp_reset_otp', 'fp_otp_expires_at', 'fp_last_otp_sent_at']);
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'OTP expired. Please request a new one.']);
        }

        if ((string) $request->otp !== (string) $storedOtp) {
            return back()->withInput()->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        // OTP valid — mark as verified
        Session::put('fp_otp_verified', true);

        return redirect()->route('password.update.form')
            ->with('status', 'OTP verified. Please enter your new password.');
    }

    // Step 3: show password update form
    public function showPasswordUpdateForm()
    {
        if (! Session::get('fp_otp_verified')) {
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'Unauthorized. Please complete OTP verification first.']);
        }

        return view('forgetpassword.passwordupdate');
    }

    // Step 3 POST: update password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        if (! Session::get('fp_otp_verified')) {
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'Unauthorized. Please complete OTP verification first.']);
        }

        $email = Session::get('fp_reset_email');
        $user  = User::where('email', $email)->first();

        if (! $user) {
            Session::forget(['fp_reset_email', 'fp_reset_role', 'fp_reset_otp', 'fp_otp_expires_at', 'fp_otp_verified', 'fp_last_otp_sent_at']);
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear all forgot-password session keys
        Session::forget(['fp_reset_email', 'fp_reset_role', 'fp_reset_otp', 'fp_otp_expires_at', 'fp_otp_verified', 'fp_last_otp_sent_at']);

        return redirect()->route('login')
            ->with('success', 'Password updated successfully. You can now login.');
    }

    // Step 2 (optional): resend OTP
    public function resendOtp(Request $request)
    {
        $email = Session::get('fp_reset_email');
        $role  = Session::get('fp_reset_role');

        if (! $email || ! $role) {
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'Please enter your email and role first.']);
        }

        // Rate limit: 1 resend per 60 seconds
        $lastSent = Session::get('fp_last_otp_sent_at');
        if ($lastSent && Carbon::parse($lastSent)->diffInSeconds(Carbon::now()) < 60) {
            $remaining = 60 - (int) Carbon::parse($lastSent)->diffInSeconds(Carbon::now());
            return back()->withErrors(['otp' => "Please wait {$remaining} seconds before resending."]);
        }

        $user = User::where('email', $email)->where('role', $role)->first();
        if (! $user) {
            Session::forget(['fp_reset_email', 'fp_reset_role', 'fp_reset_otp', 'fp_otp_expires_at', 'fp_last_otp_sent_at']);
            return redirect()->route('forgetpassword.form')
                ->withErrors(['email' => 'User not found.']);
        }

        // Generate new OTP
        $otp = random_int(100000, 999999);
        Session::put('fp_reset_otp', $otp);
        Session::put('fp_otp_expires_at', Carbon::now()->addMinutes(5)->toISOString());
        Session::put('fp_last_otp_sent_at', Carbon::now()->toISOString());

        try {
            Mail::to($user->email)->send(new ForgotPasswordOtpMail($user, $otp));
        } catch (\Exception $e) {
            Log::error('Resend OTP failed: ' . $e->getMessage());
            return back()->withErrors(['otp' => 'Failed to resend OTP. Try again later.']);
        }

        return redirect()->route('forgetpassword.otp.form')
            ->with('status', 'A new OTP has been sent to your email (valid 5 minutes).');
    }
}