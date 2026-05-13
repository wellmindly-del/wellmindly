<?php

namespace App\Traits;

use App\Models\TherapistDetails;
use Illuminate\Http\Request;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Events\UserRegistered;
use Illuminate\Support\Facades\DB;  
use App\Models\TherapistAvailability;


trait TherapiestTrait
{

    protected function getTherapiestSingleDetail($id=null){
        
      
        $data = TherapistDetails::where('id',$id)->first();

        $availabilities = [];
        
        if(isset($data->availabilities)){
            if ($data->availabilities) {
                foreach ($data->availabilities as $availability) {
                    $availabilities[$availability->day_name] = [
                        'start_time' => $availability->start_time,
                        'end_time' => $availability->end_time,
                        'is_available' => (bool)$availability->is_available,
                    ];
                }
            }
        }

        $datareq = [
            'id'              => $data->id??'',
            'first_name'     => $data->first_name??'',
            'middle_name'    => $data->middle_name??'',
            'last_name'      => $data->last_name??'',
            'profile_photo'  => $data->profile_photo??'',
            'gender'         => $data->gender??'',
            'dob'            => $data->dob??'',
            'email'          => $data->email??'',
            'phone_number'   => $data->phone_number??'',
            'websitelink'    => $data->websitelink??'',
            'city'           => $data->city??'',
            'state'          => $data->state??'',
            'country'        => $data->country??'',
            'online_method'  => $data->online_method??'',
            'specialization' => $data->specialization??'',
            'qualification'  => $data->qualification??'',
            'reg_no'         => $data->reg_no??'',
            'experience'     => $data->experience??'',
            'language'       => $data->language??'',
            'mode_session'   => $data->mode_session??'',
            'session_duration' => $data->session_duration??'',
            'availability'   => $data->availability??'',
            'fee'            => $data->fee??'',
			'billing_city'  => $data->billing_city??'',
			'billing_state'  => $data->billing_state??'',
			'billing_country'  => $data->billing_country??'',
			'phone' => $data->phone??'',
			'address_line1' => $data->address_line1??'',
			'address_line2' => $data->address_line2??'',
			'full_name' => $data->full_name??'',
			'postal_code' => $data->postal_code??'',
			'billing_email' => $data->billing_email??'',
			'currency'    => $data->currency??'',
            'free_session'   => $data->free_session??'',
            'bio'            => $data->bio??'',
            'therapy_style'  => $data->therapy_style??'',
            'achievements'   => $data->achievements??'',
            'certificates'   => $data->certificates??'',
            'linkedin'       => $data->linkedin??'',
            'instagram'      => $data->instagram??'',
            'facebook'       => $data->facebook??'',
            'userid'       => $data->user_id??'',
            'availabilities' => $availabilities,
            'password' => isset($data->user) ? $data->user->password : null,
        ];

        return $datareq;

    }


    protected function getTherapiestSingleDetailformailnotification($id=null){
      
        $data = TherapistDetails::where('user_id',$id)->first();

        $datareq = [
            'id'              => $data->id??'',
            'first_name'     => $data->first_name??'',
            'middle_name'    => $data->middle_name??'',
            'last_name'      => $data->last_name??'',
            'profile_photo'  => $data->profile_photo??'',
            'gender'         => $data->gender??'',
            'dob'            => $data->dob??'',
            'email'          => $data->email??'',
            'phone_number'   => $data->phone_number??'',
            'websitelink'    => $data->websitelink??'',
            'city'           => $data->city??'',
            'state'          => $data->state??'',
            'country'        => $data->country??'',
            'online_method'  => $data->online_method??'',
            'specialization' => $data->specialization??'',
            'qualification'  => $data->qualification??'',
            'reg_no'         => $data->reg_no??'',
            'experience'     => $data->experience??'',
            'language'       => $data->language??'',
            'mode_session'   => $data->mode_session??'',
            'session_duration' => $data->session_duration??'',
            'availability'   => $data->availability??'',
            'fee'            => $data->fee??'',
			'currency'    => $data->currency??'',
            'free_session'   => $data->free_session??'',
            'bio'            => $data->bio??'',
            'therapy_style'  => $data->therapy_style??'',
            'achievements'   => $data->achievements??'',
            'certificates'   => $data->certificates??'',
            'linkedin'       => $data->linkedin??'',
            'instagram'      => $data->instagram??'',
            'facebook'       => $data->facebook??'',
            'userid'       => $data->user_id??'',
        ];
        $datareq['availabilities'] = $data->availabilities ?? [];

        return $datareq;

    }



    protected function getAllTherapiestDetail($all=false){

        if($all){
            $data = TherapistDetails::latest()->get();
        }else{
            $data = TherapistDetails::paginate(10);
        }
       
        return $data;
    }

    protected function paginatedTherapiestDetail($paginate=10){
        
        $data = TherapistDetails::paginate($paginate);
       
        return $data;
    }

    protected function getAllTherapiestDetailByUser($all=false){
        if(auth()->user()->role=='admin'){
            if($all){
                $data = User::where('role','user')->with('therepistdetail')->get();
            }else{
                $data = User::where('role','user')->with('therepistdetail')->paginate(10);
            }
        }else{
            $data = User::where('users.id',auth()->user()->id)->with('therepistdetail')->get();
        }
        return $data;
    }

    protected function insertTherapiestSingle($data)
    {
		
	
        DB::beginTransaction();
        try {
            // Handle password setup
            $plainPassword = $data['password'] ?? '';
            $user = User::create([
                'name' => $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'],
				 'full_name' => $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'], // Add this
                'email' => $data['email'],
                'password' => Hash::make($data['password'] ?? $data['email']),
                'role' => 'therapist',
                'email_verified_at' => now(),
            ]);

            $user->passwordmail = $plainPassword;
            unset($data['password'], $data['password_confirmation']);

            // Handle profile photo upload
            if (isset($data['profile_photo']) && $data['profile_photo']) {
                $data['profile_photo'] = $data['profile_photo']->store('profile_photos', 'public');
            }

            // Handle certificate uploads
            if (isset($data['certificates']) && is_array($data['certificates'])) {
                $certPaths = [];
                foreach ($data['certificates'] as $file) {
                    if ($file) {
                        $certPaths[] = $file->store('certificates', 'public');
                    }
                }
                $data['certificates'] = json_encode($certPaths);
            } else {
                $data['certificates'] = null;
            }

            // Assign user_id to therapist
            $data['user_id'] = $user->id;
			
			

            // Create therapist record
            $therapist = TherapistDetails::create($data);


            // Save weekly availabilities
            if (!empty($data['availabilities']) && is_array($data['availabilities'])) {
                foreach ($data['availabilities'] as $day => $availability) {
                    $isAvailable = $availability['is_available'] ?? 1;
                    TherapistAvailability::create([
                        'therapist_id' => $therapist->id,
                        'day_name' => $day,
                        'start_time' => $availability['start_time'] ?? null,
                        'end_time' => $availability['end_time'] ?? null,
                        'is_available' => $isAvailable,
                    ]);
                }
            }

            DB::commit();

            // Trigger registration event
            event(new UserRegistered($user, 'register' , $plainPassword));

            return $therapist;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    protected function EditTherapiestSingleDetail($data, $id)
    {
        // ===== Handle Profile Photo =====
        if (isset($data['profile_photo']) && $data['profile_photo']) {
            $data['profile_photo'] = $data['profile_photo']->store('profile_photos', 'public');
        }

        // ===== Handle Certificates =====
        if (!empty($data['certificates'])) {
            $certPaths = [];
            foreach ($data['certificates'] as $file) {
                if ($file) {
                    $certPaths[] = $file->store('certificates', 'public');
                }
            }
            if (!empty($certPaths)) {
                $data['certificates'] = json_encode($certPaths);
            }
        }

        // ===== Check Email Already Exists =====
        $userdata = $data;
        if (!empty($userdata['email'])) {
            $user_id = TherapistDetails::where('id', $id)->value('user_id');
            $currentEmail = User::where('id', $user_id)->value('email');
            $currentEmail2 = TherapistDetails::where('id', $id)->value('email');

            if ($userdata['email'] !== $currentEmail && $userdata['email'] !== $currentEmail2) {
                $emailExists = User::where('email', $userdata['email'])
                    ->where('id', '!=', $user_id)
                    ->exists();
                $emailExistsTherapist = TherapistDetails::where('email', $userdata['email'])
                    ->where('id', '!=', $id)
                    ->exists();

                if ($emailExists || $emailExistsTherapist) {
                    return 5; // email already taken
                }

                User::where('id', $user_id)->update([
                    'email' => $userdata['email']
                ]);
            }
        }
		
		// ===== Handle User Table Password Update =====
if (!empty($data['password'])) {
    $user_id = TherapistDetails::where('id', $id)->value('user_id');
    $this->updateUserPassword([
        'user_id' => $user_id,
        'password' => $data['password']  // plain password
    ]);
}

        // ===== Update Main Therapist Details =====
        $updateData = $data;

        // Remove fields that are not part of the `therapists` table
		
		
        unset(
            $updateData['password'],
            $updateData['password_confirmation'],
            $updateData['availabilities']
        );

        TherapistDetails::where('id', $id)->update($updateData);

        // ===== Handle Availability =====
            $daysOfWeek = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
            $availabilities = $userdata['availabilities'] ?? [];
            foreach ($daysOfWeek as $day) {
                $availability = $availabilities[$day] ?? null;
                $start_time = $availability['start_time'] ?? '08:00';
                $end_time = $availability['end_time'] ?? '23:59';
                // If is_available is not set, default to 1 (available)
                $isAvailable = $availability['is_available'] ?? 1;
                TherapistAvailability::updateOrCreate(
                    [
                        'therapist_id' => $id,
                        'day_name' => $day,
                    ], 
                    [
                        'start_time' => $start_time,
                        'end_time' => $end_time,
                        'is_available' => $isAvailable,
                    ]
                );
            }

        return true;
    }

protected function deleteTherapiestSingleDetail($id)
{
    DB::beginTransaction();

    try {
        $therapist = TherapistDetails::findOrFail($id);

        $userId = $therapist->user_id;

        // therapist delete (agar soft delete nahi hai)
        $therapist->delete();

        // 🔥 HARD DELETE user
        User::where('id', $userId)->forceDelete();

        DB::commit();
        return true;

    } catch (\Exception $e) {
        DB::rollBack();
        dd($e->getMessage());
    }
}


    protected function updateUserPassword($data){

        $data['password'] = Hash::make($data['password']);
        $id = $data['user_id'];
        unset($data['user_id']);
        User::where('id',$id)->update($data);
        return true;
		
    }
	
	  public function EditTherapiestSinglestatus(array $data, $id)
    {
        // Find therapist by ID
        $therapist = TherapistDetails::find($id);

        if (!$therapist) {
            return false; // Therapist not found
        }

        // Loop through the data array and update only the keys provided
        foreach ($data as $key => $value) {
            if (isset($therapist->$key)) {
                $therapist->$key = $value;
            }
        }

        return $therapist->save();
    }

    public function getTherapiestDetailsId($userId){
        $therapist = TherapistDetails::where('user_id',$userId)->first();
        return $therapist->id;
    }

    public function getAvailableSchedule($therapistId, $day)
    {
        $thdetails = TherapistDetails::where('id', $therapistId)->first();

        if (!$thdetails || empty($thdetails->availabilities)) {
            return null; 
        }

        foreach ($thdetails->availabilities as $availability) {
            if (strcasecmp($availability->day_name, $day) === 0) {
                return [
                    'day'          => $availability->day_name,
                    'start_time'   => $availability->start_time,
                    'end_time'     => $availability->end_time,
                    'is_available' => (bool) $availability->is_available,
                ];
            }
        }

        // If no match found
        return null;
    }

	
	
}
