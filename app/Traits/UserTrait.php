<?php

namespace App\Traits;

use App\Models\User;
use App\Models\SiteInfo;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Events\CustomerRegistered;
use App\Models\Announcement;
use App\Models\Coupan;

trait UserTrait
{
     protected function getUserDetail($id=null){
       
        $data = User::with('detail')->where('id',$id)->first();

        if($data){
            $req_data['id'] = $data->id??'';
            $req_data['full_name'] = $data->detail->full_name??'';
            $req_data['nick_name'] = $data->nick_name??'';
            $req_data['profile_photo'] = $data->detail->profile_photo??'';
            $req_data['gender'] = $data->detail->gender??'';
            $req_data['dob'] = $data->detail->dob??'';
            $req_data['phone_number'] = $data->detail->phone_number??'';
            $req_data['preferred_contact'] = $data->detail->preferred_contact??'';
            $req_data['city'] = $data->detail->city??'';
            $req_data['state'] = $data->detail->state??'';
            $req_data['country'] = $data->detail->country??'';
            $req_data['online_method'] = $data->detail->online_method??'';
            $req_data['looking_for'] = $data->detail->looking_for??'';
            $req_data['concerns'] = $data->detail->concerns??'';
            $req_data['therapist_gender'] = $data->detail->therapist_gender??'';
            $req_data['therapist_lang'] = $data->detail->therapist_lang??'';
            $req_data['preferred_session_mode'] = $data->detail->preferred_session_mode??'';
            $req_data['budget'] = $data->detail->budget??'';
            $req_data['time_slot'] = $data->detail->time_slot??'';
            $req_data['current_medications'] = $data->detail->current_medications??'';
            $req_data['prev_therapy_details'] = $data->detail->prev_therapy_details??'';
            $req_data['preferred_days'] = $data->detail->preferred_days??'';
            $req_data['prev_therapy_experience'] = $data->detail->prev_therapy_experience??'';
            $req_data['emergency_name'] = $data->detail->emergency_name??'';
            $req_data['emergency_phone'] = $data->detail->emergency_phone??'';
            $req_data['emergency_relation'] = $data->detail->emergency_relation??'';
            $req_data['notifications'] = $data->detail->notifications??'';
            $req_data['username'] = $data->name??'';
            $req_data['email'] = $data->email??'';
            $req_data['university_id'] = $data->detail->university_id??'';
            $req_data['is_student'] = $data->detail->is_student??'';
			
        }else{
            $req_data=[];
        }
        return $req_data;

    }

  protected function getAllUserDetail($all = false, $riskLevel = null)
{
    if (auth()->user()->role == 'admin') {

        $query = User::where('role', 'user')->with('detail')->latest();

        // Risk Level Filter
        if ($riskLevel && $riskLevel !== 'all') {

            if ($riskLevel === 'not_attempt') {
                // Students jinke koi assessment nahi hai
                $query->whereHas('detail', function ($q) {
                    $q->where('is_student', 1);
                })->whereDoesntHave('assessments');

            } else {
                // Students jinke latest assessment ka risk_level match kare
                $query->whereHas('detail', function ($q) {
                    $q->where('is_student', 1);
                })->whereHas('assessments', function ($q) use ($riskLevel) {
                    $q->where('risk_level', $riskLevel)
                      ->whereIn('id', function ($sub) {
                          $sub->selectRaw('MAX(id)')
                              ->from('assessments')
                              ->groupBy('user_id');
                      });
                });
            }
        }

        if ($all) {
            return $query->get();
        } else {
            return $query->paginate(10)->withQueryString();
        }

    } else {
        return User::where('users.id', auth()->user()->id)->with('detail')->latest()->get();
    }
}


    protected function insertUserSingle($data){
		
       $plainPassword = $data['password'] ?? '';
        DB::beginTransaction(); 

        try {
                 $user = User::create([
                    'name' => $data['username'],
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'user',
                    'email_verified_at' =>date('Y-m-d H:i:s'),
					'added_by' => 'self',
                 ]);
         
                 unset($data['username']);
                 unset($data['email']);
                 unset($data['password']); 
                 unset($data['password_confirmation']);

                if(isset($data['profile_photo']) && $data['profile_photo']){
                    $data['profile_photo'] = $data['profile_photo']->store('profile_photos', 'public');
                }
				
				// ===== Add before UserDetail::create =====
                $data['is_student'] = isset($data['is_student']) && $data['is_student'] == 1 ? 1 : 0;
                $data['university_id'] = $data['is_student'] ? ($data['university_id'] ?? null) : null;

                 $data['added_by'] = 'self';
                 $data['user_id'] = $user->id;
                 $data['concerns'] = json_encode($data['concerns']);
                 if (isset($data['preferred_days']) && is_array($data['preferred_days'])) {
                    $data['preferred_days'] = json_encode($data['preferred_days']);
                } else {
                    $data['preferred_days'] = null; // or []
                }
                // Notifications
                if (isset($data['notifications']) && is_array($data['notifications'])) {
                    $data['notifications'] = json_encode($data['notifications']);
                } else {
                    $data['notifications'] = null; // or json_encode([])
                }

                // Therapist languages
                if (isset($data['therapist_lang']) && is_array($data['therapist_lang'])) {
                    $data['therapist_lang'] = json_encode($data['therapist_lang']);
                } else {
                    $data['therapist_lang'] = null; // or json_encode([])
                }
                 $userDetail = UserDetail::create($data);

                DB::commit();

                // send event AFTER commit
                $user->passwordmail = $plainPassword;
				
				$supportEmail = SiteInfo::where('data_key', 'contact_email')->value('data_value');

                try {
                    if (auth()->check() && auth()->user()->role === 'admin') {
                        event(new CustomerRegistered($user, 'admin', 'register'));
                    } else {
                        event(new CustomerRegistered($user, $supportEmail, 'self', 'register'));
                    }
                } catch (\Exception $e) {
                    Log::error('CustomerRegistered event failed: ' . $e->getMessage());
                }

                // ✅ return true on success
                return $user->id;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('User create failed: ' . $e->getMessage());
                return false; // ❗ important
            }

    }

    protected function EditUserSingleDetail($data, $id)
    {
        // Check Email Already exists
        if (!empty($data['email'])) {
            $currentEmail = User::where('id', $id)->value('email');

            if ($data['email'] !== $currentEmail) {
                $emailExists = User::where('email', $data['email'])
                    ->where('id', '!=', $id)
                    ->exists();

                if ($emailExists) {
                    return 5; // email already exists
                }

                User::where('id', $id)->update([
                    'email' => $data['email']
                ]);
            }
        }

        DB::beginTransaction();

        try {

            /* ===============================
            1. UPDATE PASSWORD (User table)
            ================================ */
            if (!empty($data['password'])) {
                User::where('id', $id)->update([
                    'password' => bcrypt($data['password'])
                ]);
            }

            unset($data['password']);
            unset($data['password_confirmation']); 
            unset($data['email']);

            /* ===============================
            2. UPDATE USER NAME
            ================================ */
            if (isset($data['username'])) {
                User::where('id', $id)->update(['name' => $data['username']]);
                unset($data['username']);
            }
			
			if (isset($data['nick_name'])) {
                User::where('id', $id)->update(['nick_name' => $data['nick_name']]);
                unset($data['nick_name']);
            }

            /* ===============================
            3. FILE UPLOAD
            ================================ */
            if (!empty($data['profile_photo'])) {
                $data['profile_photo'] = $data['profile_photo']->store('profile_photos', 'public');
            }

            /* ===============================
            4. JSON FIELDS
            ================================ */
            foreach (['concerns', 'preferred_days', 'notifications', 'therapist_lang'] as $field) {
                if (!empty($data[$field])) {
                    $data[$field] = json_encode($data[$field]);
                }
            }

            /* ===============================
            5. UPDATE USER DETAILS
            ================================ */
            $updated = UserDetail::where('user_id', $id)->update($data);

            DB::commit();
            return $updated;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("EditUserSingleDetail failed: " . $e->getMessage());
            throw new \Exception("Failed to update user details: " . $e->getMessage());
        }
    }



    protected function deleteUserDetail($id)
    {
        DB::beginTransaction();

        try {

            // Delete coupons
            Coupan::where('user_id', $id)->delete();

            $userDetailsId = UserDetail::where('user_id', $id)->value('id');

            // Remove user from announcements JSON
            Announcement::whereJsonContains('user_detail_ids', (string)$userDetailsId)
                ->get()
                ->each(function ($announcement) use ($userDetailsId) {

                    $userDetailIds = $announcement->user_detail_ids ?? [];

                    // Ensure it's an array
                    if (!is_array($userDetailIds)) {
                        $userDetailIds = json_decode($userDetailIds, true) ?? [];
                    }

                    if (($key = array_search((string)$userDetailsId, $userDetailIds)) !== false) {
                        unset($userDetailIds[$key]);

                        $announcement->update([
                            'user_detail_ids' => array_values($userDetailIds)
                        ]);
                    }
                });

            // Delete user detail
            UserDetail::where('user_id', $id)->delete();

            // Delete user permanently
            User::where('id', $id)->forceDelete();

            DB::commit();

            return true;

        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('User delete failed: ' . $e->getMessage());

            return false;
        }
    }


}
