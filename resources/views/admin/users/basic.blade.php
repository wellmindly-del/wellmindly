<div class="tab-pane active" id="basic-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Personal Information</h3>
                <p class="section-subtitle">Enter the customer's basic details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Full Name -->
            <div class="form-group">
                <label class="form-label" for="full_name">
                    Full Name <span class="required">*</span>
                </label>
                <input type="text" 
                       name="full_name" 
                       id="full_name" 
                       class="form-input"
                       placeholder="Enter full name" 
                       value="{{ old('full_name', $customerdetails->full_name ?? '') }}"
                       data-validate="required|min:2|max:100">
                <div class="error-message" id="full_name-error"></div>
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label class="form-label" for="gender">
                    Gender <span class="required">*</span>
                </label>
                <select name="gender" id="gender" class="form-input" data-validate="required">
                    <option value="">-- Select Gender --</option>
                    <option value="male" {{ old('gender', $customerdetails->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $customerdetails->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $customerdetails->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                    <option value="prefer_not_to_say" {{ old('gender', $customerdetails->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                </select>
                <div class="error-message" id="gender-error"></div>
            </div>

            <!-- Date of Birth -->
            <div class="form-group">
                <label class="form-label" for="dob">
                    Date of Birth <span class="required">*</span>
                </label>
                <input type="date" 
                       name="dob" 
                       id="dob" 
                       class="form-input"
                       value="{{ old('dob', $customerdetails->dob ?? '') }}"
                       data-validate="required|date|age:5">
                <div class="error-message" id="dob-error"></div>
            </div>

            <!-- Profile Photo -->
            <div class="form-group">
                <label class="form-label" for="profile_photo">
                    Profile Photo <span class="text-gray-400">(optional)</span>
                </label>
                <div class="file-upload-wrapper" id="photo-upload-wrapper">
                    <input type="file" 
                        id="profile_photo" 
                        name="profile_photo" 
                        accept=".jpg,.jpeg,.png"
                        class="hidden"
                        data-validate="image|filesize:2048"
                        onchange="handleFileSelectWithPreview(this, 'photo-upload-wrapper', 'profile-preview-container')">
                    <div class="file-upload-icon">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="file-upload-text">
                        <span>Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 mt-1">JPG, JPEG, PNG (Max 2MB)</p>
                    <p class="text-sm text-amber-600 mt-2 font-medium" id="photo-file-name"></p>
                </div>
                
                <!-- Preview Toggle & Container -->
                <div class="preview-section mt-3" id="preview-section">
                    <div class="preview-toggle-container" id="preview-toggle-container" 
                         style="{{ isset($customerdetails->profile_photo) && $customerdetails->profile_photo ? '' : 'display: none;' }}">
                        <button type="button" class="preview-toggle-btn" onclick="toggleImagePreview('profile-preview-container')" id="preview-toggle-btn">
                            <svg class="preview-icon-eye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="preview-btn-text">View Image</span>
                            <svg class="preview-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <span class="text-sm text-gray-500 ml-3" id="current-photo-label">
                            @if(isset($customerdetails->profile_photo) && $customerdetails->profile_photo)
                                Current photo uploaded
                            @endif
                        </span>
                    </div>
                    
                    <div class="image-preview-container" id="profile-preview-container">
                        <div class="image-preview-inner">
                            <div class="image-preview-header">
                                <span class="image-preview-title">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Image Preview
                                </span>
                                <button type="button" class="image-preview-close" onclick="toggleImagePreview('profile-preview-container')">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="image-preview-body">
                                <img src="{{ isset($customerdetails->profile_photo) && $customerdetails->profile_photo ? asset('public/' . $customerdetails->profile_photo) : '' }}" 
                                     alt="Profile Preview" 
                                     id="profile-preview-image"
                                     class="preview-image">
                                <div class="image-preview-overlay">
                                    <button type="button" class="zoom-btn" onclick="openFullscreen('profile-preview-image')">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                        </svg>
                                        Full View
                                    </button>
                                </div>
                            </div>
                            <div class="image-preview-footer">
                                <span class="image-info" id="profile-image-info">
                                    @if(isset($customerdetails->profile_photo) && $customerdetails->profile_photo)
                                        Current uploaded image
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="error-message" id="profile_photo-error"></div>
            </div>

            <!-- Student Checkbox -->
            <div class="form-group">
                <label class="form-label">Are You a Student?</label>
                <label class="student-toggle {{ old('is_student', $customerdetails->is_student ?? 0) == 1 ? 'checked' : '' }}" id="student-toggle-label">
                    <input type="hidden" name="is_student" value="0">
                    <input type="checkbox" 
                           name="is_student" 
                           id="is_student"
                           value="1"
                           class="w-5 h-5 accent-amber-500"
                           {{ old('is_student', $customerdetails->is_student ?? 0) == 1 ? 'checked' : '' }}
                           onchange="toggleStudentField()">
                    <span class="ml-3 text-sm font-medium text-gray-700">Yes, I am a student</span>
                </label>
            </div>

            <!-- University Dropdown -->
            <div class="form-group" id="university_group" style="display: {{ old('is_student', $customerdetails->is_student ?? 0) == 1 ? 'block' : 'none' }};">
                <label class="form-label" for="university_id">
                    Select University <span class="required" id="university-required">*</span>
                </label>
                <select name="university_id" id="university_id" class="form-input">
                    <option value="">-- Select University --</option>
                    @if(isset($colleges))
                        @foreach($colleges as $college)
                            <option value="{{ $college['id'] }}" {{ old('university_id', $customerdetails->university_id ?? '') == $college['id'] ? 'selected' : '' }}>
                                {{ $college['college_name'] }}
                            </option>
                        @endforeach
                    @endif
					 <!-- Other Option -->
    <option value="-1" 
        {{ old('university_id', $thdetails->university_id ?? '') == -1 ? 'selected' : '' }}>
        Other
    </option>
                </select>
                <div class="error-message" id="university_id-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('admin.userlist') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            @if(!empty($customerdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('basic-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#contact-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>