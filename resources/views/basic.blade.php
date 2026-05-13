<div class="tab-pane fade active show" id="basic-info" role="tabpanel" aria-labelledby="nav-basic-info-tab">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700" for="first_name">First Name :</label>
            <input type="text" name="first_name" id="first_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Enter your first name" value="{{ old('first_name') }}" required>
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700" for="middle_name">Middle Name :</label>
            <input type="text" name="middle_name" id="middle_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Enter your middle name (optional)" value="{{ old('middle_name') }}">
        </div>

        <div class="space-y-2">
            <label class="block text-sm font-medium text-gray-700" for="last_name">Last Name :</label>
            <input type="text" name="last_name" id="last_name" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Enter your last name" value="{{ old('last_name') }}" required>
        </div>

        <div class="space-y-2">
            <!-- Profile Photo -->
            <label class="block text-sm font-medium text-gray-700" for="profile_photo">Profile Photo :</label>
            <input type="file" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="profile_photo" name="profile_photo" 
                   accept=".jpg,.jpeg,.png" placeholder="Upload your profile picture">
        </div>

        <div class="space-y-2">
            <!-- Gender -->
            <label class="block text-sm font-medium text-gray-700" for="gender">Gender :</label>
            <select name="gender" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
            </select>
        </div>

        <div class="space-y-2">
            <!-- DOB -->
            <label class="block text-sm font-medium text-gray-700" for="dob">Date of Birth :</label>
            <input type="date" name="dob" id="dob" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                   placeholder="Select your date of birth" value="{{ old('dob') }}" required>
        </div>

        <div class="col-span-full flex justify-end mt-6">
            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200" onclick="showTab('#contact-info')">Next</button>
        </div>
    </div>
</div>
