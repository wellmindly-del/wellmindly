<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Auth;

class LoginController extends Controller
{
   
/**
    public function index(Request $req){
        $type = $req->type??'user'; 
        $credentials = $req->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if(Auth::attempt($credentials)){
            $role = Auth::user()->role;
            if($role=='therapist'){
                $role = 'user';
            }
            if($type == $role){

                $req->session()->regenerate();
                if(Auth::user()->role=='admin'){
                    return redirect()->intended('/adminarea');
                }
                else if(Auth::user()->role == 'therapist'){
                    return redirect()->intended('/therapist');
                }
                else if(Auth::user()->role == 'user'){
                    return redirect()->intended('/customer');
                }
                else{
                    return redirect()->route('home'); 
                }
            }else{
                Auth::logout();
                return redirect()->route('login')->with('error',"Invalid Login");
            }
        }else{
         return redirect()->back()->with('error','invalid details');
        }
    }
 **/
 
 
 public function index(Request $req)
{
    $type = $req->type ?? 'user'; 

    $credentials = $req->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $role = $user->role;



    // 🔹 End student first login check
		// pehle user_details se status nikaalo
$details = DB::table('user_details')
    ->where('user_id', $user->id)
    ->first();

// sirf normal user ke liye check chale
if ($user->role == 'user') {

    // check karo details mila ya nahi
    if ($details && $details->status == 0) {

        Auth::logout();

        return redirect()->route('login')
            ->with('error', 'Your Account is not Active');
    }
}
 

        // Treat therapist as 'user' for type checking
        if ($role == 'therapist') {
            $role = 'user';
        }
		
		

        // Check if requested type matches user role
        if ($type != $role) {
            Auth::logout();
            return redirect()->route('login')->with('error', "Invalid Login");
        }

        // If therapist, check status in therapists table
        if ($user->role == 'therapist') { 
            $therepistdetail = $user->therepistdetail; // Using relationship
            if (!$therepistdetail || $therepistdetail->status != 1) { 
                Auth::logout();
                return redirect()->route('login')->with('error', "Your account is not active. ");
            }
        }

        $req->session()->regenerate();

        // Redirect based on role
        if ($user->role == 'admin') {
            return redirect()->intended('/adminarea');
        } elseif ($user->role == 'therapist') {
            return redirect()->intended('/therapist');
        } elseif ($user->role == 'user') {
            return redirect()->intended('/customer');
        } else {
            return redirect()->route('home'); 
        }

    } else {
        return redirect()->back()->with('error', 'Invalid details');
    }
}

    public function login(){
		 //   updateMettingShoppingData(28);
		if (Auth::guard('university')->check()) {
			return redirect()->route('wellmindly'); // dashboard pe bhej do
		}

        return view('login');
    }

    public function adminlogin(){
       return view('admin.authentication.sign-in.index');
    }


   public function logout(Request $request){
    Auth::logout();
    if(request()->has('helpline_url')){
        return redirect()->to(request()->input('helpline_url'))->with('success',"Logout Successfully");
    }
    return redirect()->route('wellmindly')->with('success',"Logout Successfully");
   }

}
