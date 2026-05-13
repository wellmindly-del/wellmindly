<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Traits\UserTrait;
use App\Traits\TherapiestTrait;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewTherapistRequestMail;
use Illuminate\Support\Facades\Auth as Authdata;
use App\Models\TherapistDetails;
use App\Models\User;


class RegisterController extends Controller
{
    use UserTrait,TherapiestTrait;

    public function index(){

    }

public function therapistregister(RegisterRequest $req)
{
    $validated = $req->validated();
    $user = Authdata::user();

    // ===== Admin role check =====
    if ($user && $user->role == 'admin') {
        $validated['status'] = 1;
        $validated['aproovestatus'] = 2;
    }
    $data = [];
    foreach ($validated as $key => $value) {
        $key = str_replace(['[', ']'], '', $key);
        $data[$key] = $value;
    }
    if (isset($data['language']) && is_array($data['language'])) {
        $data['language'] = json_encode($data['language']);
    }

    try {
        if ($req->editid) {
            $updateid = $req->editid;
            unset($data['editid']);
            $this->EditTherapiestSingleDetail($data, $updateid);

            if ($req->ajax() || $req->input('ajaxrequest')) {
                return response()->json(['status' => 'success', 'message' => 'Updated successfully.']);
            }
            return redirect()->route('admin.therapylist')->with('success', 'Updated successfully.');
        } else {
            unset($data['editid']);
            $this->insertTherapiestSingle($data);
            if ($req->ajax() || $req->input('ajaxrequest')) {
                return response()->json(['status' => 'success', 'message' => 'Profile created successfully.']);
            }
            return back()->with('success', 'Profile created successfully.');
        }
    } catch (\Exception $e) {
        if ($req->ajax() || $req->input('ajaxrequest')) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
        return back()->with('error', $e->getMessage());
    }
}

    public function registerthrepistbyadmin(RegisterRequest $req){

           $validated = $req->validated();
          $loginuser = Authdata::user();
		// ===== Admin role check =====
		if ($loginuser && $loginuser->role == 'admin') {
			$validated['status'] = 1;
			$validated['aproovestatus'] = 2;
		}
           $data = [];
           foreach ($validated as $key => $value) {
                 $key = str_replace(['[', ']'], '', $key);
                $data[$key ] = $value;
           }
          $data['language'] = json_encode($data['language']);
          
           if($req->editid){
                $updateid = $req->editid;
                unset($data['editid']);
               $da = $this->EditTherapiestSingleDetail($data,$req->editid);
               return redirect()->route('admin.therapylist')->with('success','Updated Sucessfully');
           }
           else{
            unset($data['editid']);
            $email = $data['email'] ?? null;
             if ($email) {
            $existsInUser =User::where('email', $email)->exists();
            $existsInTherapist =TherapistDetails::where('email', $email)->exists();
                  if ($existsInUser || $existsInTherapist) {
            return back()->withErrors(['email' => 'Email already exists in the system.'])->withInput();
             }
          }
             $this->insertTherapiestSingle($data);
           }
           

            if ($req->ajax()) {
                return response()->json(['success' =>true,'messege'=>'Registered Sucessfully']);
             }


        return redirect()->route('admin.therapylist')->with('success','Registered Sucessfully');
    }

    // public function userRegister(UserRegisterRequest $request)
    // {
        // $validated = $request->validated();


        // if($request->editid){
            // $updateid = $validated['editid'];
            // unset($validated['editid']);

            // if( $this->EditUserSingleDetail($validated,$updateid)){
                // return redirect()->route('admin.userlist')->with('success', 'Customer updated successfully.');
            // }else{
                // return redirect()->back()->with('error', 'Customer updated unsuccessfully.'); 
            // }
        // }

         // $email = $validated['email'] ?? null;
             // if ($email) {
            // $existsInUser =User::where('email', $email)->exists();
                  // if ($existsInUser) {
                  // return back()->withErrors(['email' => 'Email already exists in the system.'])->withInput();
             // }
			 // else
			 // {
		  // if(!$this->insertUserSingle($validated)){
               // return response()->json(['success' =>false,'errors'=>'Somthing Went Wrong','messege'=>'Not Registered, Try Again']);
            // }
			 // }
          // } 
         // if ($request->ajax()) {
                // return response()->json(['success' =>true,'messege'=>'Registered Sucessfully']);
          // }
        // return redirect()->route('admin.userlist')->with('success', 'Profile saved successfully.');
    // }
	
	public function userRegister(UserRegisterRequest $request)
	{
		$validated = $request->validated();
		
		if ($request->editid) {
			$updateid = $validated['editid'];
			unset($validated['editid']);
			if ($this->EditUserSingleDetail($validated, $updateid)) {
				return redirect()->route('admin.userlist')->with('success', 'Customer updated successfully.');
			} else {
				return redirect()->back()->with('error', 'Customer updated unsuccessfully.');
			}
		}

		$email = $validated['email'] ?? null;
		
		if ($email) {
			$existsInUser = User::where('email', $email)->exists();
			if ($existsInUser) {
				return back()->withErrors(['email' => 'Email already exists in the system.'])->withInput();
			} else {
				$userId = $this->insertUserSingle($validated); // ✅ userId store kiya
				if (!$userId) {
					return response()->json(['success' => false, 'errors' => 'Something Went Wrong', 'message' => 'Not Registered, Try Again']);
				}
				createcoupon($userId); // ✅ Coupon create karo naye user ke liye
			}
		} 

		if ($request->ajax()) {
			return response()->json(['success' => true, 'message' => 'Registered Successfully']);
		}
		
		return redirect()->route('admin.userlist')->with('success', 'Profile saved successfully.');
	}


    public function createProfileuser(UserRegisterRequest $request)
    {
        $validated = $request->validated();

        $isFrontend = $validated['frontendForm'] ?? null;
        unset($validated['frontendForm']);

        $userId = $this->insertUserSingle($validated);

        if (!$userId) {
            return back()->withInput()->with('error', 'Something went wrong. Please try again.');
        }

        if ($isFrontend) {

            createcoupon($userId);

            return redirect()->route('login')
                ->with('success', 'Profile Created. You can Login here!!');
        }

        return back()->with('success', 'Profile created successfully.');
    }


}
