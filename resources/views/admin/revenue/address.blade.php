<div class="tab-pane" id="address" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Address Information</h3>
                <p class="section-subtitle">Enter complete address details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5">

            <!-- Address Line 1 -->
            <div class="form-group">
                <label class="form-label" for="address_line1">
                    Address Line 1 <span class="required">*</span>
                </label>
                <textarea name="address_line1" 
                          id="address_line1"
                          rows="3"
                          class="form-input"
                          placeholder="Enter complete address"
                          data-validate="required|min:10|max:500">{{ old('address_line1', $college->address_line1 ?? '') }}</textarea>
                <div class="error-message" id="address_line1-error"></div>
            </div>

            <!-- Address Line 2 -->
            <div class="form-group">
                <label class="form-label" for="address_line2">
                    Address Line 2 <span class="text-gray-400">(optional)</span>
                </label>
                <textarea name="address_line2" 
                          id="address_line2"
                          rows="2"
                          class="form-input"
                          placeholder="Additional address details"
                          data-validate="max:500">{{ old('address_line2', $college->address_line2 ?? '') }}</textarea>
                <div class="error-message" id="address_line2-error"></div>
            </div>

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-5">

            <!-- City -->
            <div class="form-group">
                <label class="form-label" for="city">
                    City <span class="required">*</span>
                </label>
                <input type="text" 
                       name="city" 
                       id="city"
                       class="form-input"
                       placeholder="Enter city"
                       value="{{ old('city', $college->city ?? '') }}"
                       data-validate="required|alpha|min:2|max:100">
                <div class="error-message" id="city-error"></div>
            </div>

            <!-- District -->
            <div class="form-group">
                <label class="form-label" for="district">
                    District <span class="required">*</span>
                </label>
                <input type="text" 
                       name="district" 
                       id="district"
                       class="form-input"
                       placeholder="Enter district"
                       value="{{ old('district', $college->district ?? '') }}"
                       data-validate="required|alpha|min:2|max:100">
                <div class="error-message" id="district-error"></div>
            </div>

            <!-- State -->
            <div class="form-group">
                <label class="form-label" for="state">
                    State <span class="required">*</span>
                </label>
                <input type="text" 
                       name="state" 
                       id="state"
                       class="form-input"
                       placeholder="Enter state"
                       value="{{ old('state', $college->state ?? '') }}"
                       data-validate="required|alpha|min:2|max:100">
                <div class="error-message" id="state-error"></div>
            </div>

            <!-- Country -->
            <div class="form-group">
                <label class="form-label" for="country">
                    Country <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="country" 
                       id="country"
                       class="form-input"
                       placeholder="Country"
                       value="{{ old('country', $college->country ?? 'India') }}"
                       data-validate="alpha|max:100">
                <div class="error-message" id="country-error"></div>
            </div>

            <!-- Pincode -->
            <div class="form-group">
                <label class="form-label" for="pincode">
                    Pincode <span class="required">*</span>
                </label>
                <input type="text" 
                       name="pincode" 
                       id="pincode"
                       class="form-input"
                       placeholder="123456"
                       maxlength="6"
                       value="{{ old('pincode', $college->pincode ?? '') }}"
                       data-validate="required|pincode">
                <div class="error-message" id="pincode-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#contact')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#login')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>