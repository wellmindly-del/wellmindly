<div class="tab-pane" id="documents" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Document Upload</h3>
                <p class="section-subtitle">Upload university documents (Logo, Certificates)</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- College Logo -->
            <div class="form-group">
                <label class="form-label" for="college_logo">
                    University Logo <span class="text-gray-400">(optional)</span>
                </label>
                
                <div class="file-upload-wrapper" id="logo-upload-wrapper">
                    <input type="file" 
                           id="college_logo" 
                           name="college_logo" 
                           accept=".jpg,.jpeg,.png"
                           class="hidden"
                           data-validate="image|filesize:2048"
                           onchange="handleFileSelect(this, 'logo-upload-wrapper', 'logo-preview')">
                    <div class="file-upload-icon">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="file-upload-text">
                        <span>Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 mt-1">JPG, JPEG, PNG (Max 2MB)</p>
                    <p class="text-sm text-green-600 mt-2 font-medium" id="logo-file-name"></p>
                </div>
                
                <!-- Preview Toggle & Container -->
                @if(isset($college->college_logo) && $college->college_logo)
                <div class="preview-section mt-3">
                    <div class="preview-toggle-container" id="logo-preview-toggle" style="display: flex;">
                        <button type="button" class="preview-toggle-btn" onclick="toggleImagePreview('logo-preview-container')" id="logo-toggle-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="preview-btn-text">View Image</span>
                            <svg class="preview-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <span class="text-sm text-gray-500 ml-3">Current logo uploaded</span>
                    </div>
                    
                    <div class="image-preview-container" id="logo-preview-container">
                        <div class="image-preview-inner">
                            <div class="image-preview-header">
                                <span class="image-preview-title">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Logo Preview
                                </span>
                                <button type="button" class="image-preview-close" onclick="toggleImagePreview('logo-preview-container')">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="image-preview-body">
                                <img src="{{ asset('public/' . $college->college_logo) }}" 
                                     alt="Logo Preview" 
                                     id="logo-preview"
                                     class="preview-image">
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="preview-section mt-3" style="display: none;">
                    <div class="preview-toggle-container" id="logo-preview-toggle">
                        <button type="button" class="preview-toggle-btn" onclick="toggleImagePreview('logo-preview-container')" id="logo-toggle-btn">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <span class="preview-btn-text">View Image</span>
                        </button>
                    </div>
                    
                    <div class="image-preview-container" id="logo-preview-container">
                        <div class="image-preview-inner">
                            <div class="image-preview-header">
                                <span class="image-preview-title">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Logo Preview
                                </span>
                                <button type="button" class="image-preview-close" onclick="toggleImagePreview('logo-preview-container')">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="image-preview-body">
                                <img src="" alt="Logo Preview" id="logo-preview" class="preview-image">
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="error-message" id="college_logo-error"></div>
            </div>

            <!-- Affiliation Certificate -->
            <div class="form-group">
                <label class="form-label" for="affiliation_certificate">
                    Affiliation Certificate <span class="text-gray-400">(optional)</span>
                </label>
                
                <div class="file-upload-wrapper" id="affiliation-upload-wrapper">
                    <input type="file" 
                           id="affiliation_certificate" 
                           name="affiliation_certificate" 
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="hidden"
                           data-validate="filesize:2048"
                           onchange="handleDocumentSelect(this, 'affiliation-upload-wrapper', 'affiliation-file-name')">
                    <div class="file-upload-icon">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="file-upload-text">
                        <span>Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 mt-1">PDF, JPG, JPEG, PNG (Max 2MB)</p>
                    <p class="text-sm text-green-600 mt-2 font-medium" id="affiliation-file-name"></p>
                </div>
                
                @if(isset($college->affiliation_certificate) && $college->affiliation_certificate)
                <div class="mt-2">
                    <a href="{{ asset('public/' . $college->affiliation_certificate) }}" 
                       target="_blank"
                       class="inline-flex items-center gap-2 text-cyan-600 text-sm hover:text-cyan-700 underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View Existing Certificate
                    </a>
                </div>
                @endif
                
                <div class="error-message" id="affiliation_certificate-error"></div>
            </div>

            <!-- Accreditation Certificate -->
            <div class="form-group md:col-span-2">
                <label class="form-label" for="accreditation_certificate">
                    Accreditation Certificate <span class="text-gray-400">(optional)</span>
                </label>
                
                <div class="file-upload-wrapper" id="accreditation-upload-wrapper">
                    <input type="file" 
                           id="accreditation_certificate" 
                           name="accreditation_certificate" 
                           accept=".pdf,.jpg,.jpeg,.png"
                           class="hidden"
                           data-validate="filesize:2048"
                           onchange="handleDocumentSelect(this, 'accreditation-upload-wrapper', 'accreditation-file-name')">
                    <div class="file-upload-icon">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="file-upload-text">
                        <span>Click to upload</span> or drag and drop
                    </p>
                    <p class="text-xs text-gray-500 mt-1">PDF, JPG, JPEG, PNG (Max 2MB)</p>
                    <p class="text-sm text-green-600 mt-2 font-medium" id="accreditation-file-name"></p>
                </div>
                
                @if(isset($college->accreditation_certificate) && $college->accreditation_certificate)
                <div class="mt-2">
                    <a href="{{ asset('public/' . $college->accreditation_certificate) }}" 
                       target="_blank"
                       class="inline-flex items-center gap-2 text-cyan-600 text-sm hover:text-cyan-700 underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        View Existing Certificate
                    </a>
                </div>
                @endif
                
                <div class="error-message" id="accreditation_certificate-error"></div>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#login')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#status')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function handleDocumentSelect(input, wrapperId, fileNameId) {
    const wrapper = document.getElementById(wrapperId);
    const fileName = document.getElementById(fileNameId);
    const errorEl = document.getElementById(`${input.id}-error`);
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        const validTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Only PDF, JPG, JPEG, PNG files are allowed
                `;
            }
            input.value = '';
            wrapper.classList.remove('has-file');
            showToast('error', 'Please select a valid file');
            return;
        }
        
        if (file.size > maxSize) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    File size (${sizeInMB}MB) exceeds 2MB limit
                `;
            }
            input.value = '';
            wrapper.classList.remove('has-file');
            showToast('error', `File size exceeds 2MB limit`);
            return;
        }
        
        wrapper.classList.add('has-file');
        if (fileName) {
            fileName.innerHTML = `
                <span class="text-green-600">✓</span> ${file.name} 
                <span class="text-gray-500">(${sizeInMB}MB)</span>
            `;
        }
        if (errorEl) errorEl.innerHTML = '';
        
        validateField(input);
        showToast('success', 'File selected successfully');
        
    } else {
        wrapper.classList.remove('has-file');
        if (fileName) fileName.textContent = '';
        if (errorEl) errorEl.innerHTML = '';
    }
}
</script>