<!-- Session Info Tab -->
<div class="tab-pane" id="session-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Session Availability</h3>
                <p class="section-subtitle">When is the student available for therapy sessions?</p>
            </div>
        </div>

        @php 
            $preferred_days = [];
            if(isset($customerdetails->preferred_days) && $customerdetails->preferred_days){
                $preferred_days = json_decode($customerdetails->preferred_days, true) ?? [];
            }
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Preferred Days -->
            <div class="form-group">
                <label class="form-label">
                    Preferred Days <span class="required">*</span>
                </label>
                <div class="checkbox-group">
                    @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturaday', 'Sunday'] as $day)
                    <label class="checkbox-item {{ in_array($day, old('preferred_days', $preferred_days)) ? 'checked' : '' }}">
                        <input type="checkbox"
                               name="preferred_days[]"
                               value="{{ $day }}"
                               {{ in_array($day, old('preferred_days', $preferred_days)) ? 'checked' : '' }}
                               onchange="toggleCheckboxItem(this)">
                        <span>{{ $day }}</span>
                    </label>
                    @endforeach
                </div>
                <div class="error-message" id="preferred_days-error"></div>
            </div>

            <!-- Preferred Time Slots -->
            <div class="form-group">
                <label class="form-label" for="time_slot">
                    Preferred Time Slots
                </label>
                <select name="time_slot" 
                        id="time_slot" 
                        class="form-input">
                    <option value="">-- Select --</option>
                    @foreach (['Morning', 'Afternoon', 'Evening', 'Flexible'] as $slot)
                    <option value="{{ $slot }}" {{ old('time_slot', $customerdetails->time_slot ?? '') == $slot ? 'selected' : '' }}>
                        {{ $slot }}
                    </option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('college.students.index') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#therapy-preferences')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
            @if(!empty($customerdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('session-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#additional-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- Additional Info Tab -->
<div class="tab-pane" id="additional-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Medical Information</h3>
                <p class="section-subtitle">Optional medical and background details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Current Medications -->
            <div class="form-group">
                <label class="form-label" for="current_medications">
                    Current Medications (if any)
                </label>
                <input type="text" 
                       name="current_medications" 
                       id="current_medications" 
                       class="form-input"
                       placeholder="List medications..." 
                       value="{{ old('current_medications', $customerdetails->current_medications ?? '') }}">
            </div>

            <!-- Previous Therapy Experience -->
            <div class="form-group">
                <label class="form-label" for="prev_therapy_experience">
                    Previous Therapy Experience
                </label>
                <select name="prev_therapy_experience" 
                        id="prev_therapy_experience" 
                        class="form-input">
                    <option value="">-- Select --</option>
                    <option value="yes" {{ old('prev_therapy_experience', $customerdetails->prev_therapy_experience ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('prev_therapy_experience', $customerdetails->prev_therapy_experience ?? '') == 'no' ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <!-- Previous Therapy Details -->
            <div class="form-group md:col-span-2">
                <label class="form-label" for="prev_therapy_details">
                    Previous Therapy Details
                </label>
                <textarea name="prev_therapy_details" 
                          id="prev_therapy_details" 
                          class="form-input"
                          rows="3"
                          placeholder="If yes, please provide details...">{{ old('prev_therapy_details', $customerdetails->prev_therapy_details ?? '') }}</textarea>
            </div>

        </div>
    </div>

    <!-- Emergency Contact Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Emergency Contact</h3>
                <p class="section-subtitle">Emergency contact information for the student</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Emergency Name -->
            <div class="form-group">
                <label class="form-label" for="emergency_name">
                    Contact Name
                </label>
                <input type="text" 
                       name="emergency_name" 
                       id="emergency_name" 
                       class="form-input"
                       placeholder="Name" 
                       value="{{ old('emergency_name', $customerdetails->emergency_name ?? '') }}">
            </div>

            <!-- Emergency Phone -->
            <div class="form-group">
                <label class="form-label" for="emergency_phone">
                    Contact Phone
                </label>
                <input type="text" 
                       name="emergency_phone" 
                       id="emergency_phone" 
                       class="form-input"
                       placeholder="Phone" 
                       value="{{ old('emergency_phone', $customerdetails->emergency_phone ?? '') }}">
            </div>

            <!-- Emergency Relation -->
            <div class="form-group">
                <label class="form-label" for="emergency_relation">
                    Relationship
                </label>
                <input type="text" 
                       name="emergency_relation" 
                       id="emergency_relation" 
                       class="form-input"
                       placeholder="Relation" 
                       value="{{ old('emergency_relation', $customerdetails->emergency_relation ?? '') }}">
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('college.students.index') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#session-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
            @if(!empty($customerdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('additional-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#account-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- Account Info Tab -->
<div class="tab-pane" id="account-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Account Settings</h3>
                <p class="section-subtitle">Set up login credentials and preferences</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Username -->
            <div class="form-group">
                <label class="form-label" for="username">
                    Username <span class="required">*</span>
                </label>
                <input type="text" 
                       name="username" 
                       id="username"
                       class="form-input"
                       placeholder="Enter username"
                       value="{{ old('username', $customerdetails->username ?? '') }}"
                       data-validate="required|min:3|max:50">
                <div class="error-message" id="username-error"></div>
            </div>

            @if(!isset($customerdetails->username))
            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">
                    Password <span class="required">*</span>
                </label>
                <div class="password-wrapper">
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-input"
                           placeholder="Enter password"
                           data-validate="required|password"
                           oninput="checkPasswordStrength(this.value); checkPasswordMatch();">
                    <button type="button" 
                            class="password-toggle"
                            onclick="togglePassword('password')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                
                <!-- Password Strength Indicator -->
                <div class="mt-2">
                    <div class="password-strength">
                        <div class="password-strength-bar"></div>
                        <div class="password-strength-bar"></div>
                        <div class="password-strength-bar"></div>
                        <div class="password-strength-bar"></div>
                        <div class="password-strength-bar"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-1 text-xs mt-2">
                        <span id="req-length" class="text-gray-500"><span class="req-icon">○</span> 8+ characters</span>
                        <span id="req-upper" class="text-gray-500"><span class="req-icon">○</span> Uppercase</span>
                        <span id="req-lower" class="text-gray-500"><span class="req-icon">○</span> Lowercase</span>
                        <span id="req-number" class="text-gray-500"><span class="req-icon">○</span> Number</span>
                        <span id="req-symbol" class="text-gray-500"><span class="req-icon">○</span> Symbol (@$!%*?&)</span>
                    </div>
                </div>
                <div class="error-message" id="password-error"></div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="form-label" for="password_confirmation">
                    Confirm Password <span class="required">*</span>
                </label>
                <div class="password-wrapper">
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           class="form-input"
                           placeholder="Confirm password"
                           data-validate="required|match:password"
                           oninput="checkPasswordMatch()">
                    <button type="button" 
                            class="password-toggle"
                            onclick="togglePassword('password_confirmation')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <div id="password-match-status"></div>
                <div class="error-message" id="password_confirmation-error"></div>
            </div>
            @endif

        </div>
    </div>

    <!-- Notification Preferences Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Notification Preferences</h3>
                <p class="section-subtitle">How should the student receive notifications?</p>
            </div>
        </div>

        @php 
            $notifications = [];
            if(isset($customerdetails->notifications) && $customerdetails->notifications){
                $notifications = json_decode($customerdetails->notifications, true) ?? [];
            }
        @endphp

        <div class="form-group">
            <label class="form-label">
                Notification Methods <span class="required">*</span>
            </label>
            <div class="checkbox-group">
                @foreach (['Email', 'SMS', 'App Notifications'] as $notify)
                <label class="checkbox-item {{ in_array($notify, old('notifications', $notifications)) ? 'checked' : '' }}">
                    <input type="checkbox"
                           name="notifications[]"
                           value="{{ $notify }}"
                           {{ in_array($notify, old('notifications', $notifications)) ? 'checked' : '' }}
                           onchange="toggleCheckboxItem(this)">
                    <span>{{ $notify }}</span>
                </label>
                @endforeach
            </div>
            <div class="error-message" id="notifications-error"></div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('college.students.index') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#additional-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
            @if(!empty($customerdetails))
                <!-- Update Button (Edit Mode) -->
                <button type="submit" id="submitBtn" class="btn btn-update">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Update Student
                </button>
            @else
                <!-- Create Button (Add Mode) -->
                <button type="submit" id="submitBtn" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Student
                </button>
            @endif
        </div>
    </div>
</div>
<script>
function togglePassword(id) {
    const input = document.getElementById(id);

    if (!input) {
        console.log("Input not found:", id);
        return;
    }

    const wrapper = input.closest('.password-wrapper');
    const button = wrapper ? wrapper.querySelector('.password-toggle') : null;

    if (input.type === "password") {
        input.type = "text";
        if (button) button.innerHTML = "🙈";
    } else {
        input.type = "password";
        if (button) button.innerHTML = "👁️";
    }
}
</script>