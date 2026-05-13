<div class="tab-pane fade active show" id="basic-info" role="tabpanel" aria-labelledby="nav-basic-info-tab">
    <div class="row">

        <div class="col-sm-4">
            <label class="form-label" for="first_name">First Name :</label>
            <input type="text" name="first_name" id="first_name" class="form-control" 
                   placeholder="Enter your first name" value="{{ old('first_name') }}" required>
        </div>

        <div class="col-sm-4">
            <label class="form-label" for="middle_name">Middle Name :</label>
            <input type="text" name="middle_name" id="middle_name" class="form-control" 
                   placeholder="Enter your middle name (optional)" value="{{ old('middle_name') }}">
        </div>

        <div class="col-sm-4">
            <label class="form-label" for="last_name">Last Name :</label>
            <input type="text" name="last_name" id="last_name" class="form-control" 
                   placeholder="Enter your last name" value="{{ old('last_name') }}" required>
        </div>

        <div class="col-sm-4">
            <!-- Profile Photo -->
            <label class="form-label" for="profile_photo">Profile Photo :</label>
            <input type="file" class="form-control" id="profile_photo" name="profile_photo" 
                   accept=".jpg,.jpeg,.png" placeholder="Upload your profile picture">
        </div>

        <div class="col-sm-4">
            <!-- Gender -->
            <label class="form-label" for="gender">Gender :</label>
            <select name="gender" class="form-control" id="gender" required>
                <option value="">-- Select Gender --</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
            </select>
        </div>

        <div class="col-sm-4">
            <!-- DOB -->
            <label class="form-label" for="dob">Date of Birth :</label>
            <input type="date" name="dob" id="dob" class="form-control" 
                   placeholder="Select your date of birth" value="{{ old('dob') }}" required>
        </div>

        <div class="col-sm-12 mt-3">
            <button class="btn btn-primary float-end" onclick="document.getElementById('contact-info-tab').click()">Next</button>
        </div>
    </div>
</div>
