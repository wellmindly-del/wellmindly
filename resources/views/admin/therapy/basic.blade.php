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
                <p class="section-subtitle">Enter the Counsellor's basic details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- First Name -->
            <div class="form-group">
                <label class="form-label" for="first_name">
                    First Name <span class="required">*</span>
                </label>
                <input type="text" 
                       name="first_name" 
                       id="first_name" 
                       class="form-input"
                       placeholder="Enter first name" 
                       value="{{ old('first_name', $thdetails->first_name ?? '') }}"
                       data-validate="required|alpha|min:2|max:50">
                <div class="error-message" id="first_name-error"></div>
            </div>

            <!-- Middle Name -->
            <div class="form-group">
                <label class="form-label" for="middle_name">
                    Middle Name
                </label>
                <input type="text" 
                       name="middle_name" 
                       id="middle_name" 
                       class="form-input"
                       placeholder="Enter middle name (optional)" 
                       value="{{ old('middle_name', $thdetails->middle_name ?? '') }}"
                       data-validate="alpha|max:50">
                <div class="error-message" id="middle_name-error"></div>
            </div>

            <!-- Last Name -->
            <div class="form-group">
                <label class="form-label" for="last_name">
                    Last Name <span class="required">*</span>
                </label>
                <input type="text" 
                       name="last_name" 
                       id="last_name" 
                       class="form-input"
                       placeholder="Enter last name" 
                       value="{{ old('last_name', $thdetails->last_name ?? '') }}"
                       data-validate="required|alpha|min:2|max:50">
                <div class="error-message" id="last_name-error"></div>
            </div>

            <!-- Gender -->
            <div class="form-group">
                <label class="form-label" for="gender">
                    Gender <span class="required">*</span>
                </label>
                <select name="gender" id="gender" class="form-input" data-validate="required">
                    <option value="">-- Select Gender --</option>
                    <option value="male" {{ old('gender', $thdetails->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('gender', $thdetails->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ old('gender', $thdetails->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                    <option value="prefer_not_to_say" {{ old('gender', $thdetails->gender ?? '') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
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
                       value="{{ old('dob', $thdetails->dob ?? '') }}"
                       data-validate="required|date|age:18">
                <div class="error-message" id="dob-error"></div>
            </div>

            <!-- Profile Photo - Enhanced with Toggle Preview -->
            <div class="form-group">
                <label class="form-label" for="profile_photo">
                    Profile Photo <span class="required">*</span>
                </label>
                <div class="file-upload-wrapper" id="photo-upload-wrapper">
                    <input type="file" 
                        id="profile_photo" 
                        name="profile_photo" 
                        accept=".jpg,.jpeg,.png"
                        class="hidden"
                        data-validate="{{ empty($thdetails->profile_photo) ? 'required|' : '' }}image|filesize:2048"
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
                    <p class="text-sm text-cyan-600 mt-2 font-medium" id="photo-file-name"></p>
                </div>
                
                <!-- Preview Toggle Button & Container -->
                <div class="preview-section mt-3" id="preview-section">
                    <!-- Toggle Button - Shows when there's an image -->
                    <div class="preview-toggle-container" id="preview-toggle-container" 
                         style="{{ isset($thdetails->profile_photo) && $thdetails->profile_photo ? '' : 'display: none;' }}">
                        <button type="button" class="preview-toggle-btn" onclick="toggleImagePreview('profile-preview-container')" id="preview-toggle-btn">
                            <svg class="preview-icon-eye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg class="preview-icon-eye-off hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                            <span class="preview-btn-text">View Image</span>
                            <svg class="preview-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <span class="text-sm text-gray-500 ml-3" id="current-photo-label">
                            @if(isset($thdetails->profile_photo) && $thdetails->profile_photo)
                                Current photo uploaded
                            @endif
                        </span>
                    </div>
                    
                    <!-- Image Preview Container with Animation -->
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
                                <img src="{{ isset($thdetails->profile_photo) && $thdetails->profile_photo ? asset('public/' . $thdetails->profile_photo) : '' }}" 
                                     alt="Profile Preview" 
                                     id="profile-preview-image"
                                     class="preview-image">
                                <div class="image-preview-overlay" id="profile-preview-overlay">
                                    <button type="button" class="zoom-btn" onclick="openFullscreen('profile-preview-image')">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                        </svg>
                                        Full View
                                    </button>
                                </div>
                            </div>
                            <div class="image-preview-footer" id="profile-preview-footer">
                                <span class="image-info" id="profile-image-info">
                                    @if(isset($thdetails->profile_photo) && $thdetails->profile_photo)
                                        Current uploaded image
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="error-message" id="profile_photo-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('admin.therapylist') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            @if(!empty($thdetails))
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

<!-- Fullscreen Image Modal -->
<div class="fullscreen-modal" id="fullscreen-modal" onclick="closeFullscreen()">
    <div class="fullscreen-content" onclick="event.stopPropagation()">
        <button type="button" class="fullscreen-close" onclick="closeFullscreen()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img src="" alt="Full Preview" id="fullscreen-image">
    </div>
</div>