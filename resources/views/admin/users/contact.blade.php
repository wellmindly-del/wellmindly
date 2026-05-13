<div class="tab-pane" id="contact-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Contact Information</h3>
                <p class="section-subtitle">Enter the customer's contact details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Email -->
            <div class="form-group">
                <label class="form-label" for="email">
                    Email Address <span class="required">*</span>
                </label>
                <input type="email" 
                       name="email" 
                       id="email"
                       class="form-input"
                       placeholder="Enter email address" 
                       value="{{ old('email', $customerdetails->email ?? '') }}"
                       data-validate="required|email"
                       onblur="checkEmailExists(this.value)">
                <div id="email-status"></div>
                <div class="error-message" id="email-error"></div>
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label class="form-label" for="phone_number">
                    Phone Number <span class="required">*</span>
                </label>
                <input type="text" 
                       name="phone_number" 
                       id="phone_number" 
                       maxlength="12"
                       class="form-input"
                       placeholder="Enter phone number"
                       value="{{ old('phone_number', $customerdetails->phone_number ?? '') }}"
                       data-validate="required|phone">
                <div class="error-message" id="phone_number-error"></div>
            </div>

        </div>
    </div>

    <!-- Address Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Address Details</h3>
                <p class="section-subtitle">Enter the customer's location information</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- Country -->
            <div class="form-group">
                <label class="form-label" for="country">
                    Country <span class="required">*</span>
                </label>
                <select name="country" 
                        id="country" 
                        class="form-input"
                        onchange="changeState(this)"
                        data-validate="required">
                    <option value="">-- Select Country --</option>
                    @foreach($country as $cntry)
                    <option value="{{ $cntry['iso2'] }}"
                        {{ old('country', $customerdetails->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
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
                <select name="state" 
                        id="state" 
                        class="form-input"
                        onchange="changeCity(this)"
                        data-validate="required">
                    <option value="">-- Select State --</option>
                    @if(isset($states))
                        @foreach($states as $state)
                        <option value="{{ $state->iso2 }}"
                            {{ old('state', $customerdetails->state ?? '') == $state->iso2 ? 'selected' : '' }}>
                            {{ $state->name }}
                        </option>
                        @endforeach
                    @endif
                </select>
                <div class="error-message" id="state-error"></div>
            </div>

            <!-- City -->
			{{--  <div class="form-group">
                <label class="form-label" for="city">
                    City <span class="required">*</span>
                </label>
                <select name="city" 
                        id="city" 
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select City --</option>
                    @if(isset($cities))
                        @foreach($cities as $city)
                        <option value="{{ $city['name'] }}"
                            {{ old('city', $customerdetails->city ?? '') == $city['name'] ? 'selected' : '' }}>
                            {{ $city['name'] }}
                        </option>
                        @endforeach
                    @endif
                </select>
                <div class="error-message" id="city-error"></div>
            </div>  --}}

        </div>
    </div>

    <!-- Preferred Contact Section -->
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Communication Preferences</h3>
                <p class="section-subtitle">How would the customer like to be contacted?</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5">

            <!-- Preferred Contact Method -->
            <div class="form-group">
                <label class="form-label" for="preferred_contact">
                    Preferred Contact Method <span class="required">*</span>
                </label>
                <select name="preferred_contact" 
                        id="preferred_contact"
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select Method --</option>
                    @foreach(['Call', 'Whatsapp', 'Email', 'App only'] as $preferred_contact)
                    <option value="{{ $preferred_contact }}"
                        {{ old('preferred_contact', $customerdetails->preferred_contact ?? '') == $preferred_contact ? 'selected' : '' }}>
                        {{ $preferred_contact }}
                    </option>
                    @endforeach
                </select>
                <div class="error-message" id="preferred_contact-error"></div>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#basic-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
            @if(!empty($customerdetails))
            <button type="button" class="btn btn-success" onclick="saveTabData('contact-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                </svg>
                Save Changes
            </button>
            @endif
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#therapy-preferences')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>