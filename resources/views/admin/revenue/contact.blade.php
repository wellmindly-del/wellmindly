<div class="tab-pane" id="contact" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Contact Information</h3>
                <p class="section-subtitle">Enter university contact details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Official Email -->
            <div class="form-group">
                <label class="form-label" for="official_email">
                    Official Email <span class="required">*</span>
                </label>
                <input type="email" 
                       name="official_email" 
                       id="official_email"
                       class="form-input"
                       placeholder="official@university.edu"
                       value="{{ old('official_email', $college->official_email ?? '') }}"
                       data-validate="required|email">
                <div class="error-message" id="official_email-error"></div>
            </div>

            <!-- Alternate Email -->
            <div class="form-group">
                <label class="form-label" for="alternate_email">
                    Alternate Email <span class="text-gray-400">(optional)</span>
                </label>
                <input type="email" 
                       name="alternate_email" 
                       id="alternate_email"
                       class="form-input"
                       placeholder="alternate@email.com"
                       value="{{ old('alternate_email', $college->alternate_email ?? '') }}">
                <div class="error-message" id="alternate_email-error"></div>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label class="form-label" for="phone">
                    Phone Number <span class="required">*</span>
                </label>
                <input type="tel" 
                       name="phone" 
                       id="phone"
                       class="form-input"
                       placeholder="9876543210"
                       maxlength="12"
                       value="{{ old('phone', $college->phone ?? '') }}"
                       data-validate="required|phone">
                <div class="error-message" id="phone-error"></div>
            </div>

            <!-- Alternate Phone -->
            <div class="form-group">
                <label class="form-label" for="alternate_phone">
                    Alternate Phone <span class="text-gray-400">(optional)</span>
                </label>
                <input type="tel" 
                       name="alternate_phone" 
                       id="alternate_phone"
                       class="form-input"
                       placeholder="9876543211"
                       maxlength="12"
                       value="{{ old('alternate_phone', $college->alternate_phone ?? '') }}">
                <div class="error-message" id="alternate_phone-error"></div>
            </div>

            <!-- Website -->
            <div class="form-group">
                <label class="form-label" for="website">
                    Website URL <span class="text-gray-400">(optional)</span>
                </label>
                <input type="url" 
                       name="website" 
                       id="website"
                       class="form-input"
                       placeholder="https://www.university.edu"
                       value="{{ old('website', $college->website ?? '') }}"
                       data-validate="url">
                <div class="error-message" id="website-error"></div>
            </div>

            <!-- Fax -->
            <div class="form-group">
                <label class="form-label" for="fax">
                    Fax <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="fax" 
                       id="fax"
                       class="form-input"
                       placeholder="Fax number"
                       value="{{ old('fax', $college->fax ?? '') }}"
                       data-validate="max:50">
                <div class="error-message" id="fax-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#basic')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#address')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>