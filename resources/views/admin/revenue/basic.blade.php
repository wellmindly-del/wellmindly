<div class="tab-pane active" id="basic" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Basic Information</h3>
                <p class="section-subtitle">Enter the university's basic details</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- College Name -->
            <div class="form-group">
                <label class="form-label" for="college_name">
                    University Name <span class="required">*</span>
                </label>
                <input type="text" 
                       name="college_name" 
                       id="college_name"
                       class="form-input"
                       placeholder="Enter university name"
                       value="{{ old('college_name', $college->college_name ?? '') }}"
                       data-validate="required|min:3|max:200">
                <div class="error-message" id="college_name-error"></div>
            </div>

            <!-- Short Name -->
            <div class="form-group">
                <label class="form-label" for="short_name">
                    Short Name <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="short_name" 
                       id="short_name"
                       class="form-input"
                       placeholder="e.g., MIT"
                       value="{{ old('short_name', $college->short_name ?? '') }}"
                       data-validate="max:50">
                <div class="error-message" id="short_name-error"></div>
            </div>

            <!-- College Code -->
            <div class="form-group">
                <label class="form-label" for="college_code">
                    University Code (AICTE/University) <span class="required">*</span>
                </label>
                <input type="text" 
                       name="college_code" 
                       id="college_code"
                       class="form-input"
                       placeholder="Enter code"
                       value="{{ old('college_code', $college->college_code ?? '') }}"
                       data-validate="required|alphanumeric|max:50">
                <div class="error-message" id="college_code-error"></div>
            </div>

            <!-- Established Year -->
            <div class="form-group">
                <label class="form-label" for="established_year">
                    Established Year <span class="text-gray-400">(optional)</span>
                </label>
                <input type="number" 
                       name="established_year" 
                       id="established_year"
                       class="form-input"
                       placeholder="YYYY"
                       min="1800"
                       max="{{ date('Y') }}"
                       value="{{ old('established_year', $college->established_year ?? '') }}"
                       data-validate="year">
                <div class="error-message" id="established_year-error"></div>
            </div>

            <!-- College Type -->
            <div class="form-group">
                <label class="form-label" for="college_type">
                    University Type <span class="required">*</span>
                </label>
                <select name="college_type" 
                        id="college_type" 
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select Type --</option>
                    <option value="Govt" {{ old('college_type', $college->college_type ?? '') == 'Govt' ? 'selected' : '' }}>Government</option>
                    <option value="Private" {{ old('college_type', $college->college_type ?? '') == 'Private' ? 'selected' : '' }}>Private</option>
                    <option value="Semi-Govt" {{ old('college_type', $college->college_type ?? '') == 'Semi-Govt' ? 'selected' : '' }}>Semi-Government</option>
                </select>
                <div class="error-message" id="college_type-error"></div>
            </div>

            <!-- Affiliated University -->
            <div class="form-group">
                <label class="form-label" for="affiliated_university">
                    Affiliated University <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="affiliated_university" 
                       id="affiliated_university"
                       class="form-input"
                       placeholder="Enter affiliated university"
                       value="{{ old('affiliated_university', $college->affiliated_university ?? '') }}"
                       data-validate="max:200">
                <div class="error-message" id="affiliated_university-error"></div>
            </div>

            <!-- Accreditation -->
            <div class="form-group">
                <label class="form-label" for="accreditation">
                    Accreditation (NAAC Grade, NBA) <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="accreditation" 
                       id="accreditation"
                       class="form-input"
                       placeholder="e.g., NAAC A++"
                       value="{{ old('accreditation', $college->accreditation ?? '') }}"
                       data-validate="max:100">
                <div class="error-message" id="accreditation-error"></div>
            </div>

            <!-- College Category -->
            <div class="form-group">
                <label class="form-label" for="college_category">
                    University Category <span class="required">*</span>
                </label>
                <select name="college_category" 
                        id="college_category" 
                        class="form-input"
                        data-validate="required">
                    <option value="">-- Select Category --</option>
                    <option value="Engineering" {{ old('college_category', $college->college_category ?? '') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                    <option value="Medical" {{ old('college_category', $college->college_category ?? '') == 'Medical' ? 'selected' : '' }}>Medical</option>
                    <option value="Arts" {{ old('college_category', $college->college_category ?? '') == 'Arts' ? 'selected' : '' }}>Arts</option>
                    <option value="Commerce" {{ old('college_category', $college->college_category ?? '') == 'Commerce' ? 'selected' : '' }}>Commerce</option>
                    <option value="Science" {{ old('college_category', $college->college_category ?? '') == 'Science' ? 'selected' : '' }}>Science</option>
                    <option value="Law" {{ old('college_category', $college->college_category ?? '') == 'Law' ? 'selected' : '' }}>Law</option>
                </select>
                <div class="error-message" id="college_category-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <a href="{{ route('college.index') }}" class="btn btn-danger">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#contact')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>