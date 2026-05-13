@extends('therapist.template.layout')

@section('main')

<style>
/* ===== Responsive Two-Column Layout ===== */
.responsivecolumn {
    display: flex;

}

@media (max-width: 768px) {
    .responsivecolumn {
        display: block;
    }
}

.responsivecolumnright {
    width: 60%;
    margin: auto;
    margin-top: 0px;
}

@media (max-width: 768px) {
    .responsivecolumnright {
        width: 100%;
    }
}
</style>

<main class="p-4">


    {{-- 🔹 Breadcrumb + Header Section --}}
    <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5">
        <div class="mb-1 w-full">
            <div class="mb-4 mt-2 flex items-center justify-between px-2 grid grid-cols-2">
                {{-- Breadcrumb --}}
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center">
                        <li class="inline-flex items-center">
                            <a href="{{ route('therapist.dashboard') }}"
                                class="text-gray-700 hover:text-gray-900 inline-flex items-center">
                                <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                    </path>
                                </svg>
                                Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <a href="#" class="text-gray-700 hover:text-gray-900 ml-1 lg:ml-2 text-sm font-medium">
                                    Account
                                </a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="text-gray-400 ml-1 lg:ml-2 text-sm font-medium" aria-current="page">
                                    Change Password
                                </span>
                            </div>
                        </li>
                    </ol>
                </nav>

                {{-- Page Title --}}
                <div class="text-end">
                    <div class="items-center space-x-2 sm:space-x-3 ml-auto mx-0" style="margin-right: 0px;">
                        <span class="font-semibold text-gray-900" style="margin-left: 0px;">Change Password</span>
                    </div>
                </div>
            </div>

            {{-- Flash Messages --}}
            @if ($errors->any())
            <div style="color: red; text-align: center;">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if (session('success'))
            <div id="successid" x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 translate-x-10"
                class="fixed top-6 right-6 z-50 bg-green-400 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2">

                <span class="font-semibold">
                    {{ session('success') }}
                </span>
            </div>
            @endif

            @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
            @endif
        </div>
    </div>

    <div class="max-w-6xl mx-auto mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6  responsivecolumn">


            {{-- ===== Left Column: Update Profile ===== --}}
            <div class="bg-white p-4" style="width:100%;">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2"> Profile Photo</h3>

                <form method="POST" enctype="multipart/form-data" class="space-y-6"
                    action="{{ route('therapist.updateProfile') }}">
                    @csrf


                    {{-- ===== Profile Photo ===== --}}
                    <div class="flex flex-col sm:flex-row items-center gap-6">
                        <div id="photo-container" class="relative inline-block">
                            @if(!empty($therapist->profile_photo))
                            <img id="profilePreview" src="{{ asset('public') }}/{{$therapist->profile_photo }}"
                                alt="Profile" class="w-24 h-24  object-cover border border-gray-300"
                                style="height:100px;width:100px;border-radius:5px;">
                            @else
                            <div id="profilePreview"
                                class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 border border-gray-300">
                                <i class="fa-regular fa-user text-3xl"></i>
                            </div>
                            @endif

                            {{-- Edit Icon (top-right corner) --}}
                            <label for="profileInput"
                                class="absolute top-0 right-0 bg-white rounded-full p-1 shadow cursor-pointer hover:bg-gray-100">
                                <i class="fa-regular fa-pen-to-square text-gray-700 text-sm"></i>
                            </label>

                            <input type="file" id="profileInput" name="profile_photo" accept="image/*" class="hidden" />
                        </div>
                    </div>



                    <input type="hidden" name="id" value="{{ old('id', $customerdetails->id ?? '') }}">

                    {{-- Personal Info --}}
                    <div class="grid grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="first_name">First Name :</label>

                            <input type="text" name="first_name" id="first_name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter your first name"
                                value="{{ old('first_name', $therapist->first_name ?? '') }}" required>
                        </div>




                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="middle_name">Middle Name
                                :</label>
                            <input type="text" name="middle_name" id="middle_name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter your middle name (optional)"
                                value="{{ old('middle_name',$therapist->middle_name ?? '') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="last_name">Last Name :</label>
                            <input type="text" name="last_name" id="last_name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter your last name"
                                value="{{ old('last_name',$therapist->last_name ?? '') }}" required>
                        </div>


                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="email">Email Address :</label>
                            <input type="email" name="email" id="email"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter your email address"
                                value="{{ old('email', $therapist->email ?? '') }}" required readonly>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="phone_number">Phone
                                Number:</label>
                            <input type="text" name="phone_number" id="phone_number"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Enter your phone or WhatsApp number"
                                value="{{ old('phone_number',$therapist->phone_number ?? '') }}">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="websitelink">Website / Portfolio
                                Link :</label>
                            <input type="url" name="websitelink" id="websitelink"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="https://yourwebsite.com"
                                value="{{ old('websitelink',$therapist->websitelink ?? '') }}" required>
                        </div>


                        <div>
                            <!-- Gender -->
                            <label class="block text-sm font-medium text-gray-700" for="gender">Gender :</label>
                            <select name="gender"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                id="gender" required>
                                <option value="">-- Select Gender --</option>
                                <option value="male"
                                    {{ old('gender',$therapist->gender ?? '') == 'male' ? 'selected' : '' }}>Male
                                </option>
                                <option value="female"
                                    {{ old('gender',$therapist->gender ?? '') == 'female' ? 'selected' : '' }}>Female
                                </option>
                                <option value="other"
                                    {{ old('gender',$therapist->gender ?? '') == 'other' ? 'selected' : '' }}>Other
                                </option>
                                <option value="prefer_not_to_say"
                                    {{ old('gender',$therapist->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>
                                    Prefer not to say</option>
                            </select>
                        </div>

                        <div>
                            <!-- DOB -->
                            <label class="block text-sm font-medium text-gray-700" for="dob">Date of Birth :</label>
                            <input type="date" name="dob" id="dob"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Select your date of birth" value="{{ old('dob',$therapist->dob ?? '') }}"
                                required>
                        </div>
                    </div>

                    <!-- Address -->

                    <div class="space-y-2 col-span-full">
                        <label class="block text-lg font-medium text-gray-700 mb-3">Address :</label>
                        <div class="grid grid-cols-1 lg:grid-cols-3 lg:grid-cols-3 gap-4">


                            <!-- Country -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700" for="country">Country :</label>
                                <div class="rounded-lg shadow-sm">
                                    <select name="country" onchange="changeState(this)"
                                        class="w-full px-4 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        id="country" required>
                                        <option value="">-- Select Country --</option>
                                        @foreach($countries as $cntry)
                                        <option value="{{ $cntry['iso2'] }}"
                                            {{ old('country', $therapist->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                                            {{ $cntry['name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!-- State -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700" for="state">State :</label>
                                <div class="rounded-lg shadow-sm">
                                    <select name="state"
                                        class="w-full px-4 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        id="state" onchange="changeCity(this)" required>
                                        <option value="">-- Select State --</option>
                                        @if(isset($states))
                                        @foreach($states as $state)
                                        <option value="{{ $state['iso2'] }}"
                                            {{ old('state',$therapist->state??'') == $state['iso2'] ? 'selected' : '' }}>
                                            {{ $state['name'] }}
                                        </option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>



                            <!-- City -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700" for="city">City :</label>
                                <div class="rounded-lg shadow-sm">
                                    <select name="city"
                                        class="w-full px-4 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        id="city" required>
                                        <option value="">-- Select City --</option>
                                        @if(isset($cities))
                                        @foreach($cities as $city)
                                        <option value="{{ $city['name'] }}"
                                            {{ old('city',$therapist->city??'') == $city['name'] ? 'selected' : '' }}>
                                            {{ $city['name'] }}
                                        </option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>



                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <!-- Online Therapy -->
                                <label class="block text-sm font-medium text-gray-700" for="online_method">Available for
                                    Online Therapy? :</label>
                                <select name="online_method"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    id="online_method" required>
                                    <option value="">-- Select Option --</option>
                                    <option value="Yes"
                                        {{ old('online_method',$therapist->online_method ?? '') == 'Yes' ? 'selected' : '' }}>
                                        Yes</option>
                                    <option value="No"
                                        {{ old('online_method',$therapist->online_method ?? '') == 'No' ? 'selected' : '' }}>
                                        No</option>
                                </select>
                            </div>

                            <div class="space-y-2">
                                <!-- Session Duration -->
                                <label class="block text-sm font-medium text-gray-700" for="session_duration">Session
                                    Duration : </label>
                                <select id="session_duration" name="session_duration"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">-- Select Duration --</option>
                                    <option value="30 Minute"
                                        {{ old('session_duration',$therapist->session_duration ?? '') == '30 Minute' ? 'selected' : '' }}>
                                        30 Minute</option>
                                    <option value="45 Minute"
                                        {{ old('session_duration',$therapist->session_duration ?? '') == '45 Minute' ? 'selected' : '' }}>
                                        45 Minute</option>
                                    <option value="60 Minute"
                                        {{ old('session_duration',$therapist->session_duration ?? '') == '60 Minute' ? 'selected' : '' }}>
                                        60 Minute</option>
                                </select>

                            </div>
                        </div>


                        {{-- Preferences --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <!-- Preferred Contact Method -->
                                <div class="space-y-2">
                                    <!-- {{$therapist->specialization}} -->
                                    <!-- Specialization -->
                                    <label class="block text-sm font-medium text-gray-700"
                                        for="specialization">Specialization / Expertise : </label>
                                    <select name="specialization"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        id="specialization" required>
                                        <option value="">-- Select Specialization --</option>
                                        <option value="Depression"
                                            {{ old('specialization',$therapist->specialization ?? '') == 'Depression' ? 'selected' : '' }}>
                                            Depression</option>
                                        <option value="Anxiety"
                                            {{ old('specialization',$therapist->specialization ?? '') == 'Anxiety' ? 'selected' : '' }}>
                                            Anxiety</option>
                                        <option value="Marriage Counseling"
                                            {{ old('specialization',$therapist->specialization ?? '') == 'Marriage Counseling' ? 'selected' : '' }}>
                                            Marriage Counseling</option>
                                        <option value="Trauma"
                                            {{ old('specialization',$therapist->specialization ?? '') == 'Trauma' ? 'selected' : '' }}>
                                            Trauma</option>
                                        <option value="Child Therapy"
                                            {{ old('specialization',$therapist->specialization ?? '') == 'Child Therapy' ? 'selected' : '' }}>
                                            Child Therapy</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <div class="space-y-2">
                                    <!-- Degrees & Qualifications -->
                                    <label class="block text-sm font-medium text-gray-700" for="qualification">Degrees &
                                        Qualifications : </label>
                                    <select id="qualification" name="qualification"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">-- Select Qualification --</option>
                                        <option value="MA Psychology"
                                            {{ old('qualification',$therapist->qualification ?? '') == 'MA Psychology' ? 'selected' : '' }}>
                                            MA Psychology</option>
                                        <option value="phd"
                                            {{ old('qualification',$therapist->qualification ?? '') == 'PhD' ? 'selected' : '' }}>
                                            PhD</option>

                                    </select>
                                </div>
                            </div>

                            <div>
                                @php
                                if(isset($customerdetails->concerns) && $customerdetails->concerns){
                                $concerns = json_decode($customerdetails->concerns);
                                }else{
                                $concerns = [];
                                }
                                @endphp

                                <!-- Concerns / Issues -->
                                <div class="space-y-2">
                                    <!-- License -->
                                    <label class="block text-sm font-medium text-gray-700"
                                        for="reg_no">License/Registration Number : </label>
                                    <input type="text" name="reg_no" id="reg_no"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        value="{{ old('reg_no',$therapist->reg_no ?? '') }}">
                                </div>

                                <div class="space-y-2">
                                    <!-- Experience -->
                                    <label class="block text-sm font-medium text-gray-700" for="experience">Years of
                                        Experience : </label>
                                    <input type="number" name="experience"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        id="experience" value="{{ old('experience',$therapist->experience ?? '') }}">
                                </div>
                                <!-- Preferred Mode -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700"
                                        for="preferred_session_mode">Preferred Mode :</label>
                                    <div class="rounded-lg shadow-sm">
                                        <select id="mode_session" name="mode_session"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">-- Select Mode --</option>
                                            <option value="Online"
                                                {{ old('mode_session',$therapist->mode_session ?? '') == 'Online' ? 'selected' : '' }}>
                                                Online</option>
                                            <option value="In Person"
                                                {{ old('mode_session',$therapist->mode_session ?? '') == 'In Person' ? 'selected' : '' }}>
                                                In-person</option>
                                            <option value="Both"
                                                {{ old('mode_session',$therapist->mode_session ?? '') == 'Both' ? 'selected' : '' }}>
                                                Both</option>
                                        </select>
                                    </div>
                                    @error('preferred_session_mode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <!-- Preferred Therapist Gender -->
                                <div class="space-y-2">
                                    <!-- Approach / Therapy Style -->
                                    <label class="block text-sm font-medium text-gray-700" for="therapy_style">Approach
                                        / Therapy Style : </label>
                                    <select id="therapy_style" name="therapy_style"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">-- Select Therapy Style --</option>
                                        <option value="Cognitive Behavioral Therapy (CBT)"
                                            {{ old('therapy_style',$therapist->therapy_style ?? '') == 'Cognitive Behavioral Therapy (CBT)' ? 'selected' : '' }}>
                                            Cognitive Behavioral Therapy (CBT)</option>
                                        <option value="Dialectical Behavioral Therapy (DBT)"
                                            {{ old('therapy_style',$therapist->therapy_style ?? '') == 'Dialectical Behavioral Therapy (DBT)' ? 'selected' : '' }}>
                                            Dialectical Behavioral Therapy (DBT)</option>
                                        <option value="Psychoanalysis"
                                            {{ old('therapy_style',$therapist->therapy_style ?? '') == 'Psychoanalysis' ? 'selected' : '' }}>
                                            Psychoanalysis</option>
                                        <option value="Gestalt Therapy"
                                            {{ old('therapy_style',$therapist->therapy_style ?? '') == 'Gestalt Therapy' ? 'selected' : '' }}>
                                            Gestalt Therapy</option>
                                        <option value="Humanistic"
                                            {{ old('therapy_style',$therapist->therapy_style ?? '') == 'Humanistic' ? 'selected' : '' }}>
                                            Humanistic</option>
                                    </select>
                                </div>


                            </div>



                            <div>
                                @php /*
                                if(isset($customerdetails->therapist_lang) && $customerdetails->therapist_lang){
                                $therapist_lang = json_decode($customerdetails->therapist_lang);
                                }else{
                                $therapist_lang = [];
                                } */
                                @endphp

                                <!-- Preferred Language -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-2"> Language Spoken
                                        :</label>
                                    <div class="bg-gray-50 rounded-xl p-1 shadow-sm border border-gray-200">
                                        <div class="flex flex-wrap gap-3">
                                            @foreach (["English","Hindi","Regional"] as $lang)
                                            <label
                                                class="flex items-center space-x-2 bg-white px-3 py-2 rounded-lg shadow-sm border border-gray-200 hover:bg-blue-50 transition duration-200">
                                                <input type="checkbox" name="therapist_lang[]" value="{{ $lang }}"
                                                    {{ in_array($lang, old('therapist_lang', $language)) ? 'checked' : '' }}
                                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                                <span class="text-sm text-gray-700">{{ $lang }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    @error('therapist_lang')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                    <!-- Preferred Days -->


                                    <!-- <div class="bg-gray-50 rounded-xl p-4 shadow-sm border border-gray-200">
                    <div class="flex flex-wrap gap-3">
                        @php 
                            if(isset($customerdetails->preferred_days) && $customerdetails->preferred_days){
                                $preferred_days = json_decode($customerdetails->preferred_days);
                            }else{
                                $preferred_days = [];
                            }  
                        @endphp
                        @foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                            <label class="flex items-center space-x-2 bg-white px-3 py-2 rounded-lg shadow-sm border border-gray-200 hover:bg-blue-50 transition duration-200">
                                <input type="checkbox" name="preferred_days[]" value="{{ $day }}" {{ in_array($day, old('preferred_days', $preferred_days)) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring focus:ring-blue-200">
                                <span class="text-sm text-gray-700">{{ $day }}</span>
                            </label>
                        @endforeach
                    </div>
                </div> -->
                                    <div class="space-y-2">
                                        <!-- Consultation Fee -->
                                        <label class="block text-sm font-medium text-gray-700" for="fee">Consultation
                                            Fee (per session/hour) : </label>
                                        <input type="number" name="fee" id="fee"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            value="{{ old('fee',$therapist->fee ?? '') }}">
                                    </div>

                                    <div class="space-y-2">
                                        <!-- Free First Session -->
                                        <label class="block text-sm font-medium text-gray-700" for="free_session">Free
                                            First Session? : </label>
                                        <select id="free_session" name="free_session"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                            <option value="">-- Select Option --</option>
                                            <option value="yes"
                                                {{ old('free_session',$therapist->free_session ?? '') == 'yes' ? 'selected' : '' }}>
                                                Yes</option>
                                            <option value="no"
                                                {{ old('free_session',$therapist->free_session ?? '' ) == 'no' ? 'selected' : '' }}>
                                                No</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Budget & Availability --}}

                        <div>
                            <div class="space-y-2">
                                <!-- Short Bio -->
                                <label class="block text-sm font-medium text-gray-700" for="bio">Short Bio / About Me :
                                </label>
                                <textarea name="bio" id="bio"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    rows="3"
                                    placeholder="Write a short bio...">{{ old('bio',$therapist->bio ?? '') }}</textarea>
                            </div>
                        </div>


                        {{-- Medical & Therapy Info --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <!-- Preferred Time Slots -->
                            </div>



                            <div>

                            </div>



                            <div class="col-span-2">
                                <!-- Achievements / Awards -->
                                <label class="block text-sm font-medium text-gray-700" for="achievements">Achievements /
                                    Awards : </label>
                                <textarea name="achievements" id="achievements"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    rows="3"
                                    placeholder="List your achievements...">{{ old('achievements',$therapist->achievements ?? '') }}</textarea>
                            </div>
                        </div>

                        {{-- Emergency Contact --}}


                        <div class="col-span-2">
                            <div class="space-y-2">
                                <!-- Upload Certificates -->
                                <label class="block text-sm font-medium text-gray-700" for="certificates">Upload
                                    Certificates / Docs (PDF/JPG) : </label>
                                <input type="file" name="certificates[]" id="certificates"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    accept=".pdf,.jpg,.jpeg,.png" multiple>
                            </div>

                            @if(!empty($certificates))
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Uploaded
                                    Certificates:</label>
                                @foreach($certificates as $index => $cert)
                                <div
                                    class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-md px-3 py-2 mb-2">
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-regular fa-file text-gray-500"></i>
                                        <span
                                            class="text-sm text-gray-700 truncate max-w-xs">{{ basename($cert) }}</span>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ asset('public') }}/{{ $cert }}" target="_blank"
                                            class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-3 py-1 rounded-lg shadow">
                                            View
                                        </a>

                                        <!-- Delete Certificate -->
                                        <button type="button" class="delete-btn bg-red-500 text-white px-3 py-1 rounded"
                                            data-index="{{ $index }}">
                                            Delete
                                        </button>

                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif





                            @php
                            if(isset($customerdetails->notifications) && $customerdetails->notifications){
                            $notifications = json_decode($customerdetails->notifications);
                            }else{
                            $notifications = [];
                            }
                            @endphp

                            <!-- Notification Preferences -->
                            <div class="border-t pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Social Media Links</h3>
                                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                                    <div class="space-y-2">
                                        <!-- LinkedIn -->
                                        <label class="block text-sm font-medium text-gray-700" for="linkedin">LinkedIn :
                                        </label>
                                        <input type="url" name="linkedin" id="linkedin"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="https://linkedin.com/in/username"
                                            value="{{ old('linkedin',$therapist->linkedin ?? '') }}">
                                    </div>

                                    <div class="space-y-2">
                                        <!-- Instagram -->
                                        <label class="block text-sm font-medium text-gray-700" for="instagram">Instagram
                                            : </label>
                                        <input type="url" name="instagram" id="instagram"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="https://instagram.com/username"
                                            value="{{ old('instagram',$therapist->instagram ?? '') }}">
                                    </div>

                                    <div class="space-y-2">
                                        <!-- Facebook -->
                                        <label class="block text-sm font-medium text-gray-700" for="facebook">Facebook :
                                        </label>
                                        <input type="url" name="facebook" id="facebook"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="https://facebook.com/username"
                                            value="{{ old('facebook',$therapist->facebook ?? '') }}">
                                    </div>
                                </div>
                            </div>

                        </div>
                        {{-- Save Button --}}
                        <div class="pt-4 ">
                            <button type="submit"
                                class="bg-cyan-600 text-white px-6 py-2 rounded-lg hover:bg-cyan-700 transition focus:ring-4 focus:ring-cyan-200">
                                Save Changes
                            </button>
                        </div>
                    </div>

                </form>


            </div>



            {{-- ===== Right Column: Change Password ===== --}}
            <div class="bg-white  p-6 responsivecolumnright ">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 border-b pb-2">Change Password</h3>
                <form method="POST" action="{{ route('therapist.update.password') }}"
                    class="space-y-4 max-w-md mx-auto">
                    @csrf
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current
                            Password</label>
                        <input type="password" name="current_password" id="current_password"
                            class="border border-gray-300 rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-cyan-300 focus:outline-none"
                            required>
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">New
                            Password</label>
                        <input type="password" name="new_password" id="new_password"
                            class="border border-gray-300 rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-cyan-300 focus:outline-none"
                            required>
                    </div>

                    <div>
                        <label for="new_password_confirmation"
                            class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                            class="border border-gray-300 rounded-lg w-full px-3 py-2 focus:ring-2 focus:ring-cyan-300 focus:outline-none"
                            required>
                    </div>

                    <div class="pt-3 text-center">
                        <button type="submit"
                            class="bg-cyan-600 text-white px-4 py-2 rounded-lg hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>


{{-- JS for live preview --}}
<script>
const profileInput = document.getElementById('profileInput');
const profilePreview = document.getElementById('profilePreview');

profileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            if (profilePreview.tagName.toLowerCase() === 'img') {
                profilePreview.src = event.target.result;
            } else {
                const img = document.createElement('img');
                img.id = 'profilePreview';
                img.src = event.target.result;
                img.className = 'w-24 h-24 object-cover border border-gray-300 rounded-md';
                img.style.height = '100px';
                img.style.width = '100px';
                profilePreview.replaceWith(img);
            }
        }
        reader.readAsDataURL(file);
    }
});

function changeState(selectObj) {
    let countryCode = selectObj.value;
    let stateSelect = document.getElementById('state');
    let citySelect = document.getElementById('city');

    // Clear previous options
    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
    citySelect.innerHTML = '<option value="">-- Select City --</option>';

    if (countryCode) {
        fetch('/get-states?country_code=' + countryCode)
            .then(response => response.json())
            .then(states => {
                states.forEach(function(state) {
                    let option = document.createElement('option');
                    option.value = state.iso2;
                    option.text = state.name;
                    stateSelect.appendChild(option);
                });
            });
    }
}

function changeCity(selectObj) {
    let stateCode = selectObj.value;
    let countryCode = document.getElementById('country').value;
    let citySelect = document.getElementById('city');

    // Clear previous options
    citySelect.innerHTML = '<option value="">-- Select City --</option>';

    if (countryCode && stateCode) {
        fetch('/get-cities?country_code=' + countryCode + '&state_code=' + stateCode)
            .then(response => response.json())
            .then(cities => {
                cities.forEach(function(city) {
                    let option = document.createElement('option');
                    option.value = city.name; // ya jo bhi code key hai
                    option.text = city.name;
                    citySelect.appendChild(option);
                });
            });
    }
}

//delete certificate

document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {

        if (!confirm("Are you sure?")) return;

        let index = this.getAttribute('data-index');

        fetch(`/therapist/certificate/${index}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': `{{ csrf_token() }}`
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert("Certificate Deleted!");
                    location.reload(); // page refresh
                } else {
                    alert("Error deleting certificate");
                }
            });
    });
});

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const el = document.getElementById('successid');
        const el2 = document.getElementById('errorid');
        if (el) {
            el.style.display = 'none';
        }
        if (el2) {
            el2.style.display = 'none';
        }
    }, 10000); // 10000 milliseconds = 10 seconds
});
</script>

@endsection