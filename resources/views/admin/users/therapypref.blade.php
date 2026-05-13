<div class="tab-pane" id="therapy-preferences" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Therapy Preferences</h3>
                <p class="section-subtitle">What type of therapy is the customer looking for?</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Looking For -->
            <div class="form-group">
                <label class="form-label" for="looking_for">
                    Looking For <span class="required">*</span>
                </label>
                <select name="looking_for" 
                        id="looking_for" 
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select --</option>
                    @foreach(['Individual Therapy', 'Couples Therapy', 'Child Therapy', 'Group Therapy'] as $looking_for)
                    <option value="{{ $looking_for }}" 
                        {{ old('looking_for', $customerdetails->looking_for ?? '') == $looking_for ? 'selected' : '' }}>
                        {{ $looking_for }}
                    </option>
                    @endforeach
                </select>
                <div class="error-message" id="looking_for-error"></div>
            </div>

            <!-- Preferred Therapist Gender -->
            <div class="form-group">
                <label class="form-label" for="therapist_gender">
                    Preferred Therapist Gender <span class="required">*</span>
                </label>
                <select name="therapist_gender" 
                        id="therapist_gender"
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select --</option>
                    <option value="male" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="no_preference" {{ old('therapist_gender', $customerdetails->therapist_gender ?? '') == 'no_preference' ? 'selected' : '' }}>No Preference</option>
                </select>
                <div class="error-message" id="therapist_gender-error"></div>
            </div>

            <!-- Preferred Mode -->
            <div class="form-group">
                <label class="form-label" for="preferred_session_mode">
                    Preferred Mode <span class="required">*</span>
                </label>
                <select name="preferred_session_mode" 
                        id="preferred_session_mode"
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select --</option>
                    <option value="online" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="in_person" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'in_person' ? 'selected' : '' }}>In-person</option>
                    <option value="both" {{ old('preferred_session_mode', $customerdetails->preferred_session_mode ?? '') == 'both' ? 'selected' : '' }}>Both</option>
                </select>
                <div class="error-message" id="preferred_session_mode-error"></div>
            </div>

            <!-- Budget Range -->
            <div class="form-group">
                <label class="form-label" for="budget">
                    Budget Range (Per Session) <span class="required">*</span>
                </label>
                <input type="text" 
                       name="budget" 
                       id="budget"
                       class="form-input"
                       placeholder="e.g. 500 - 2000 INR"
                       value="{{ old('budget', $customerdetails->budget ?? '') }}"
                       data-validate="required">
                <div class="error-message" id="budget-error"></div>
            </div>

        </div>
    </div>

    <!-- Concerns Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Concerns / Issues</h3>
                <p class="section-subtitle">Select at least one concern or issue</p>
            </div>
        </div>

        @php 
            $concerns = [];
            if(isset($customerdetails->concerns) && $customerdetails->concerns){
                $concerns = json_decode($customerdetails->concerns, true) ?? [];
            }
        @endphp

        <div class="form-group">
            <label class="form-label">
                What concerns would you like to address? <span class="required">*</span>
            </label>
            <div class="checkbox-group">
                @foreach (['Depression', 'Anxiety', 'Stress', 'Relationship Issues', 'Work Burnout', 'Trauma', 'Addiction'] as $issue)
                <label class="checkbox-item {{ in_array($issue, old('concerns', $concerns)) ? 'checked' : '' }}">
                    <input type="checkbox"
                           name="concerns[]"
                           value="{{ $issue }}"
                           {{ in_array($issue, old('concerns', $concerns)) ? 'checked' : '' }}
                           onchange="toggleCheckboxItem(this)">
                    <span>{{ $issue }}</span>
                </label>
                @endforeach
            </div>
            <div class="error-message" id="concerns-error"></div>
        </div>
    </div>

    <!-- Language Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Language Preferences</h3>
                <p class="section-subtitle">Select preferred languages for therapy sessions</p>
            </div>
        </div>

        @php 
            $therapist_lang = [];
            if(isset($customerdetails->therapist_lang) && $customerdetails->therapist_lang){
                $therapist_lang = json_decode($customerdetails->therapist_lang, true) ?? [];
            }
        @endphp

        <div class="form-group">
            <label class="form-label">
                Preferred Language <span class="required">*</span>
            </label>
            <div class="checkbox-group">
                @foreach (['English', 'Hindi', 'Regional'] as $lang)
                <label class="checkbox-item {{ in_array($lang, old('therapist_lang', $therapist_lang)) ? 'checked' : '' }}">
                    <input type="checkbox"
                           name="therapist_lang[]"
                           value="{{ $lang }}"
                           {{ in_array($lang, old('therapist_lang', $therapist_lang)) ? 'checked' : '' }}
                           onchange="toggleCheckboxItem(this)">
                    <span>{{ $lang }}</span>
                </label>
                @endforeach
            </div>
            <div class="error-message" id="therapist_lang-error"></div>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#contact-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
            @if(!empty($customerdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('therapy-preferences')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#session-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>