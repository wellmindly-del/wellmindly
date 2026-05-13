<div class="tab-pane" id="professional-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Professional Credentials</h3>
                <p class="section-subtitle">Qualifications and expertise details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Specialization -->
            <div class="form-group">
                <label class="form-label" for="specialization">
                    Specialization <span class="required">*</span>
                </label>
                <select name="specialization" id="specialization" class="form-input" data-validate="required">
                    <option value="">-- Select Specialization --</option>
                    @foreach(['Depression','Anxiety','Marriage Counseling','Trauma','Child Therapy'] as $specialization)
                        <option value="{{$specialization}}" {{ old('specialization', $thdetails->specialization ?? '') == $specialization ? 'selected' : '' }}>
                            {{$specialization}}
                        </option>
                    @endforeach 
                </select>
                <div class="error-message" id="specialization-error"></div>
            </div>

            <!-- Qualification -->
            <div class="form-group">
                <label class="form-label" for="qualification">
                    Qualification <span class="required">*</span>
                </label>
                <select id="qualification" name="qualification" class="form-input" data-validate="required">
                    <option value="">-- Select Qualification --</option>
                    @foreach(['MA Psychology','PhD'] as $qualification)
                        <option value="{{$qualification}}" {{ old('qualification', $thdetails->qualification ?? '') == $qualification ? 'selected' : '' }}>
                            {{$qualification}}
                        </option>
                    @endforeach
                </select>
                <div class="error-message" id="qualification-error"></div>
            </div>

            <!-- License Number -->
            <div class="form-group">
                <label class="form-label" for="reg_no">
                    License/Registration No. <span class="required">*</span>
                </label>
                <input type="text" 
                       name="reg_no" 
                       id="reg_no" 
                       class="form-input"
                       placeholder="Enter license number"
                       value="{{ old('reg_no', $thdetails->reg_no ?? '') }}"
                       data-validate="required|min:3|max:50">
                <div class="error-message" id="reg_no-error"></div>
            </div>

            <!-- Experience -->
            <div class="form-group">
                <label class="form-label" for="experience">
                    Years of Experience <span class="required">*</span>
                </label>
                <input type="number" 
                       name="experience" 
                       id="experience"
                       class="form-input"
                       placeholder="Enter years of experience"
                       min="0"
                       max="60"
                       value="{{ old('experience', $thdetails->experience ?? '') }}"
                       data-validate="required|number|min:0|max:60">
                <div class="error-message" id="experience-error"></div>
            </div>

        </div>
    </div>

    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Languages Spoken</h3>
                <p class="section-subtitle">Select all languages the therapist can communicate in</p>
            </div>
        </div>

        @php 
            $language = [];
            if(isset($thdetails->language) && $thdetails->language){
                $language = json_decode($thdetails->language, true) ?? [];
            }
        @endphp

        <div class="checkbox-group" id="language-group">
            @foreach(['English', 'Hindi', 'Spanish', 'French', 'German', 'Regional'] as $lang)
            <label class="checkbox-item {{ in_array($lang, old('language', $language)) ? 'checked' : '' }}">
                <input type="checkbox" 
                       name="language[]" 
                       value="{{ $lang }}" 
                       {{ in_array($lang, old('language', $language)) ? 'checked' : '' }}
                       onchange="toggleCheckboxItem(this)">
                <span>{{ $lang }}</span>
            </label>
            @endforeach
        </div>
        <div class="error-message" id="language-error"></div>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#contact-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            @if(!empty($thdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('professional-info')">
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