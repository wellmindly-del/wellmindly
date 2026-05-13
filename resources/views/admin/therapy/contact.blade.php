<div class="tab-pane" id="contact-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Contact Details</h3>
                <p class="section-subtitle">How can clients reach the therapist?</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Email -->
            <div class="form-group">
                <label class="form-label" for="email">
                    Email Address <span class="required">*</span>
                </label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-input"
                       placeholder="example@email.com" 
                       value="{{ old('email', $thdetails->email ?? '') }}"
                       data-validate="required|email|unique">
                <div id="email-status"></div>
                <div class="error-message" id="email-error"></div>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label class="form-label" for="phone_number">
                    Phone Number <span class="required">*</span>
                </label>
                <input type="tel" 
                       name="phone_number" 
                       id="phone_number" 
                       class="form-input"
                       placeholder="Enter phone number"
                       maxlength="12"
                       value="{{ old('phone_number', $thdetails->phone_number ?? '') }}"
                       data-validate="required|phone|min:10|max:12">
                <div class="error-message" id="phone_number-error"></div>
            </div>

            <!-- Website Link -->
            <div class="form-group">
                <label class="form-label" for="websitelink">
                    Website / Portfolio <span class="required">*</span>
                </label>
                <input type="url" 
                       name="websitelink" 
                       id="websitelink" 
                       class="form-input"
                       placeholder="https://yourwebsite.com"
                       value="{{ old('websitelink', $thdetails->websitelink ?? '') }}"
                       data-validate="required|url">
                <div class="error-message" id="websitelink-error"></div>
            </div>

        </div>
    </div>

    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Location Information</h3>
                <p class="section-subtitle">Where is the therapist located?</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Country -->
            <div class="form-group">
                <label class="form-label" for="country">
                    Country <span class="required">*</span>
                </label>
                <select name="country" id="country" class="form-input" onchange="changeState(this)" data-validate="required">
                    <option value="">-- Select Country --</option>
                    @foreach($country as $cntry)
                        <option value="{{ $cntry['iso2'] }}" {{ old('country', $thdetails->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                            {{ $cntry['name'] }}
                        </option>
                    @endforeach
                </select>
                <div class="error-message" id="country-error"></div>
            </div>

            <!-- State -->
            <div class="form-group">
                <label class="form-label" for="state">
                    State <span class="required">*</span>
                </label>
                <select name="state" id="state" class="form-input" onchange="changeCity(this)" data-validate="required">
                    <option value="">-- Select State --</option>
                    @if(isset($states)) 
                        @foreach($states as $state)
                            <option value="{{ $state['iso2'] }}" {{ old('state', $thdetails->state ?? '') == $state['iso2'] ? 'selected' : '' }}>
                                {{ $state['name'] }}
                            </option> 
                        @endforeach
                    @endif
                </select>
                <div class="error-message" id="state-error"></div>
            </div>

            <!-- City -->
            <!-- <div class="form-group">
                <label class="form-label" for="city">
                    City <span class="required">*</span>
                </label>
                <select name="city" id="city" class="form-input" data-validate="required">
                    <option value="">-- Select City --</option>
                    @php
                        $selectedCity = old('city') ?? ($thdetails->city ?? '');
                        $selectedCity = preg_replace('/\s+/u', ' ', trim($selectedCity));
                    @endphp
                    @if(isset($cities))
                        @foreach($cities as $city)
                            @php
                                $cityName = preg_replace('/\s+/u', ' ', trim($city['name']));
                            @endphp
                            <option value="{{ $cityName }}" {{ mb_strtolower($selectedCity) === mb_strtolower($cityName) ? 'selected' : '' }}>
                                {{ $cityName }}
                            </option>
                        @endforeach
                    @endif
                </select>
                <div class="error-message" id="city-error"></div>
            </div> -->

            <!-- Online Therapy -->
            <div class="form-group">
                <label class="form-label" for="online_method">
                    Available Online? <span class="required">*</span>
                </label>
                <select name="online_method" id="online_method" class="form-input" data-validate="required">
                    <option value="">-- Select Option --</option>
                    <option value="Yes" {{ old('online_method', $thdetails->online_method ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                    <option value="No" {{ old('online_method', $thdetails->online_method ?? '') == 'No' ? 'selected' : '' }}>No</option>
                </select>
                <div class="error-message" id="online_method-error"></div>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#basic-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            @if(!empty($thdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('contact-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#professional-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>