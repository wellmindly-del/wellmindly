{{-- 
    ============================================================
    FILE: resources/views/admin/therapy/billing.blade.php
    
    customer_form.blade.php mein tab content wali jagah add karo:
    @include('admin.therapy.billing')
    
    Aur nav-tabs-container mein ye button bhi add karo:
    ============================================================
--}}

{{-- 
NAV TAB BUTTON - nav-tabs-container mein Security ke BAAD add karo:

<button class="nav-links" id="billing-info-tab" data-tab-target="#billing-info" data-step="7" type="button" role="tab">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
    </svg>
    Billing
    <span class="tab-badge"></span>
</button>

AUR HEADER MEIN STEP COUNT "6" SE "7" KARO:
<span class="text-sm font-medium text-gray-700">Step <span id="currentStep">1</span> of 7</span>

AUR PROGRESS STEPS MEIN EK AUR ADD KARO:
<div class="progress-step" data-step="7">
    <div class="progress-step-dot"></div>
    <span class="progress-step-label">Billing</span>
</div>

AUR updateProgress() mein const totalSteps = 7; karo
--}}

<div class="tab-pane" id="billing-info" role="tabpanel">

    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Billing Information</h3>
                <p class="section-subtitle">Therapist ke billing aur address details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Full Name -->
            <div class="form-group">
                <label class="form-label" for="billing_full_name">Full Name<span class="text-red-500">*</span></label>
                <input type="text"
                       id="billing_full_name"
                       name="full_name"
                       class="form-input"
                       placeholder="Full Name"
                       value="{{ old('full_name', $thdetails->full_name ?? '') }}">
            </div>

            <!-- Phone -->
            <div class="form-group">
                <label class="form-label" for="billing_phone">Phone Number<span class="text-red-500">*</span></label>
                <input type="text"
                       id="billing_phone"
                       name="phone"
                       class="form-input"
                       placeholder="Phone Number"
                       value="{{ old('billing_phone', $thdetails->phone ?? '') }}">
            </div>

            <!-- Billing Email -->
            <div class="form-group">
                <label class="form-label" for="billing_email">Billing Email<span class="text-red-500">*</span></label>
                <input type="email"
                       id="billing_email"
                       name="billing_email"
                       class="form-input"
                       placeholder="Billing Email Address"
                       value="{{ old('billing_email', $thdetails->billing_email ?? '') }}">
            </div>

            <!-- Postal Code -->
            <div class="form-group">
                <label class="form-label" for="postal_code">Postal Code <span class="text-red-500">*</span></label>
                <input type="text"
                       id="postal_code"
                       name="postal_code"
                       class="form-input"
                       placeholder="Postal Code"
                       value="{{ old('postal_code', $thdetails->postal_code ?? '') }}">
            </div>

            <!-- Address Line 1 -->
            <div class="form-group lg:col-span-2">
                <label class="form-label" for="address_line1">Address Line 1 <span class="text-red-500">*</span></label>
                <input type="text"
                       id="address_line1"
                       name="address_line1"
                       class="form-input"
                       placeholder="Address Line 1"
                       value="{{ old('address_line1', $thdetails->address_line1 ?? '') }}">
            </div>

            <!-- Address Line 2 -->
            <div class="form-group lg:col-span-3">
                <label class="form-label" for="address_line2">Address Line 2</label>
                <input type="text"
                       id="address_line2"
                       name="address_line2"
                       class="form-input"
                       placeholder="Address Line 2 (optional)"
                       value="{{ old('address_line2', $thdetails->address_line2 ?? '') }}">
            </div>

        </div>
    </div>

    {{-- Location Section --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Billing Address Location</h3>
                <p class="section-subtitle">Country, State aur City select karo</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <!-- Billing Country -->
            <div class="form-group">
                <label class="form-label" for="billing_country">Country <span class="text-red-500">*</span></label>
                <select name="billing_country"
                        id="billing_country"
                        class="form-input"
                        onchange="billingChangeState(this)">
                    <option value="">-- Select Country --</option>
                    @foreach($country as $cntry)
                        <option value="{{ $cntry['iso2'] }}"
                            {{ old('billing_country', $thdetails->billing_country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                            {{ $cntry['name'] }}
                        </option>
                    @endforeach
                </select>
            </div> 

            <!-- Billing State -->
            <div class="form-group">
                <label class="form-label" for="billing_state">State <span class="text-red-500">*</span></label>
                <select name="billing_state"
                        id="billing_state"
                        class="form-input"
                        onchange="billingChangeCity(this)">
                                        <option value="">-- Select State --</option>
                    @if(isset($states)) 
                        @foreach($states as $state)
                            <option value="{{ $state['iso2'] }}" {{ old('state', $thdetails->billing_state ?? '') == $state['iso2'] ? 'selected' : '' }}>
                                {{ $state['name'] }}
                            </option> 
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Billing City -->
            <!-- <div class="form-group">
                <label class="form-label" for="billing_city">City</label>
                <select name="billing_city"
                        id="billing_city"
                        class="form-input">
                    <option value="">-- Select City --</option>
                    @php
                        $selectedCity = old('city') ?? ($thdetails->billing_city ?? '');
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
            </div> -->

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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#security-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions">
            
                 <button type="button" class="btn btn-primary" onclick="goToNextTab('#security-info')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
           
        </div>
    </div>
</div>

