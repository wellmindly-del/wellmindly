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
                <h3 class="section-title">Session Configuration</h3>
                <p class="section-subtitle">Set up session preferences and pricing</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Mode of Session -->
            <div class="form-group">
                <label class="form-label" for="mode_session">
                    Mode of Session <span class="required">*</span>
                </label>
                <select id="mode_session" name="mode_session" class="form-input" data-validate="required">
                    <option value="">-- Select Mode --</option>
                    @foreach(['Online','In-Person','Both'] as $session_type)
                        <option value="{{ $session_type }}" {{ old('mode_session', $thdetails->mode_session ?? '') == $session_type ? 'selected' : '' }}>
                            {{ $session_type }}
                        </option>
                    @endforeach
                </select>
                <div class="error-message" id="mode_session-error"></div>
            </div>

            <!-- Session Duration -->
            <div class="form-group">
                <label class="form-label" for="session_duration">
                    Session Duration <span class="required">*</span>
                </label>
                <select id="session_duration" name="session_duration" class="form-input" data-validate="required">
                    <option value="">-- Select Duration --</option>
                    @foreach(['30 Minute','45 Minute','60 Minute'] as $session_duration)
                        <option value="{{ $session_duration }}" {{ old('session_duration', $thdetails->session_duration ?? '') == $session_duration ? 'selected' : '' }}>
                            {{ $session_duration }}
                        </option>
                    @endforeach
                </select>
                <div class="error-message" id="session_duration-error"></div>
            </div>

            <!-- Consultation Fee -->
			@php
    $currencies = \Illuminate\Support\Facades\DB::table('currencies')
        ->select('code', 'symbol')
        ->where('is_active', 1)
        ->orderBy('code')
        ->get();

    $selectedCurrency = old('currency', $thdetails->currency ?? 'INR');
@endphp

<div class="form-group">
    <label class="form-label" for="fee">
        Consultation Fee <span class="required">*</span>
    </label>

    <div class="input-group">
        <select id="currency" name="currency" class="currency-select">
            @foreach ($currencies as $currency)
                <option value="{{ $currency->code }}"
                    {{ $selectedCurrency == $currency->code ? 'selected' : '' }}>
                    {{ $currency->code }}
                </option>
            @endforeach
        </select>

        <input type="number" 
               name="fee" 
               id="fee"
               class="form-input fee-input"
               placeholder="Enter fee amount"
               min="0"
               value="{{ old('fee', $thdetails->fee ?? '') }}"
               data-validate="required|number|min:0">
    </div>

    <div class="error-message" id="fee-error"></div>
</div>


            <!-- Free First Session -->
            <div class="form-group">
                <label class="form-label" for="free_session">
                    Free First Session? <span class="required">*</span>
                </label>
                <select id="free_session" name="free_session" class="form-input" data-validate="required">
                    <option value="">-- Select Option --</option>
                    <option value="yes" {{ old('free_session', $thdetails->free_session ?? '') == 'yes' ? 'selected' : '' }}>Yes</option>
                    <option value="no" {{ old('free_session', $thdetails->free_session ?? '') == 'no' ? 'selected' : '' }}>No</option>
                </select>
                <div class="error-message" id="free_session-error"></div>
            </div>

        </div>
    </div>

    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Weekly Availability</h3>
                <p class="section-subtitle">Set available hours for each day</p>
            </div>
        </div>

        <div class="availability-grid">
            @foreach (['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                @php
                    $availability = $thdetails->availabilities->{$day} ?? null;
                    $start = old("availabilities.$day.start_time", $availability->start_time ?? '08:00');
                    $end = old("availabilities.$day.end_time", $availability->end_time ?? '23:59');
                    $isAvailable = $availability->is_available ?? true;
                    $checked = !$isAvailable ? 'checked' : '';
                    $disabled = !$isAvailable ? 'disabled' : '';
                    $startValue = !$isAvailable ? '00:00' : $start;
                    $endValue = !$isAvailable ? '00:00' : $end;
                @endphp

                <div class="availability-row">
                    <span class="availability-day">{{ $day }}</span>
                    
                    <div class="availability-times">
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-500">From:</span>
                            <input type="time" 
                                   name="availabilities[{{ $day }}][start_time]" 
                                   value="{{ $startValue }}" 
                                   class="form-input !w-32"
                                   {{ $disabled }}>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-gray-500">To:</span>
                            <input type="time" 
                                   name="availabilities[{{ $day }}][end_time]" 
                                   value="{{ $endValue }}" 
                                   class="form-input !w-32"
                                   {{ $disabled }}>
                        </div>

                        <input type="hidden" name="availabilities[{{ $day }}][is_available]" value="1">
                        
                        <div class="availability-toggle-wrapper">
                            <label class="checkbox-item !py-1 !px-2">
                                <input type="checkbox"
                                       name="availabilities[{{ $day }}][is_available]"
                                       value="0"
                                       class="availability-toggle"
                                       data-day="{{ $day }}"
                                       {{ $checked }}>
                                <span class="text-xs">Not Available</span>
                            </label>
                        </div>
                    </div>
                </div>
            @endforeach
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#professional-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            @if(!empty($thdetails))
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
                <h3 class="section-title">Bio & Approach</h3>
                <p class="section-subtitle">Tell clients about the therapist</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Short Bio -->
            <div class="form-group">
                <label class="form-label" for="bio">
                    Short Bio <span class="required">*</span>
                </label>
                <textarea name="bio" 
                          id="bio"
                          class="form-input"
                          rows="4"
                          placeholder="Write a compelling bio..."
                          data-validate="required|min:50|max:1000">{{ old('bio', $thdetails->bio ?? '') }}</textarea>
                <div class="flex justify-between mt-1">
                    <div class="error-message" id="bio-error"></div>
                    <span class="text-xs text-gray-400"><span id="bio-count">0</span>/1000</span>
                </div>
            </div>

            <!-- Therapy Style -->
            <div class="form-group">
                <label class="form-label" for="therapy_style">
                    Therapy Approach <span class="required">*</span>
                </label>
                <select id="therapy_style" name="therapy_style" class="form-input" data-validate="required">
                    <option value="">-- Select Therapy Style --</option>
                    @php
                        $selectedTherapy = old('therapy_style') ?? ($thdetails->therapy_style ?? '');
                    @endphp
                    @foreach([
                        'Cognitive Behavioral Therapy (CBT)',
                        'Dialectical Behavioral Therapy (DBT)',
                        'Psychoanalysis',
                        'Gestalt Therapy',
                        'Humanistic'
                    ] as $therapy_style)
                        <option value="{{ $therapy_style }}" {{ trim(preg_replace('/\s+/', ' ', $selectedTherapy)) === trim(preg_replace('/\s+/', ' ', $therapy_style)) ? 'selected' : '' }}>
                            {{ $therapy_style }}
                        </option>
                    @endforeach
                </select>
                <div class="error-message" id="therapy_style-error"></div>
            </div>

            <!-- Achievements -->
            <div class="form-group">
                <label class="form-label" for="achievements">
                    Achievements / Awards
                </label>
                <textarea name="achievements" 
                          id="achievements"
                          class="form-input"
                          rows="4"
                          placeholder="List achievements and awards...">{{ old('achievements', $thdetails->achievements ?? '') }}</textarea>
                <div class="error-message" id="achievements-error"></div>
            </div>

            <!-- Certificates -->
            <div class="form-group">
                <label class="form-label" for="certificates">
                    Certificates / Documents
                </label>
                <div class="file-upload-wrapper" id="cert-upload-wrapper">
                    <input type="file" 
                           name="certificates[]" 
                           id="certificates"
                           class="hidden"
                           accept=".pdf,.jpg,.jpeg,.png"
                           multiple
                           onchange="handleMultipleFileSelect(this, 'cert-upload-wrapper')">
                    <div class="file-upload-icon">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="file-upload-text">
                        <span>Click to upload</span> certificates
                    </p>
                    <p class="text-xs text-gray-500 mt-1">PDF, JPG, PNG (Multiple allowed)</p>
                    <p class="text-sm text-cyan-600 mt-2 font-medium" id="cert-file-names"></p>
                </div>
            </div>

        </div>
    </div>

    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Social Media Links</h3>
                <p class="section-subtitle">Connect with clients on social platforms</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- LinkedIn -->
            <div class="form-group">
                <label class="form-label" for="linkedin">
                    LinkedIn <span class="required">*</span>
                </label>
                <input type="url" 
                       name="linkedin" 
                       id="linkedin"
                       class="form-input"
                       placeholder="https://linkedin.com/in/username"
                       value="{{ old('linkedin', $thdetails->linkedin ?? '') }}"
                       data-validate="required|url">
                <div class="error-message" id="linkedin-error"></div>
            </div>

            <!-- Instagram -->
            <div class="form-group">
                <label class="form-label" for="instagram">
                    Instagram <span class="required">*</span>
                </label>
                <input type="url" 
                       name="instagram" 
                       id="instagram"
                       class="form-input"
                       placeholder="https://instagram.com/username"
                       value="{{ old('instagram', $thdetails->instagram ?? '') }}"
                       data-validate="required|url">
                <div class="error-message" id="instagram-error"></div>
            </div>

            <!-- Facebook -->
            <div class="form-group">
                <label class="form-label" for="facebook">
                    Facebook <span class="required">*</span>
                </label>
                <input type="url" 
                       name="facebook" 
                       id="facebook"
                       class="form-input"
                       placeholder="https://facebook.com/username"
                       value="{{ old('facebook', $thdetails->facebook ?? '') }}"
                       data-validate="required|url">
                <div class="error-message" id="facebook-error"></div>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#session-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            @if(!empty($thdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('additional-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#billing-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

	<script>
document.addEventListener("DOMContentLoaded", function () {
    const currencySelect = document.getElementById("currency");
    const selectedValue = currencySelect.value;

    currencySelect.addEventListener("change", function () {
        this.value = selectedValue; 
    });

    currencySelect.addEventListener("mousedown", function (e) {
        e.preventDefault(); 
    });
});
</script>