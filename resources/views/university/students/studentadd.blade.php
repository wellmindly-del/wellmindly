<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Fullscreen Modal -->
<div class="fullscreen-modal" id="fullscreen-modal" onclick="closeFullscreen()">
    <div class="fullscreen-content" onclick="event.stopPropagation()">
        <button type="button" class="fullscreen-close" onclick="closeFullscreen()">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <img src="" alt="Full Preview" id="fullscreen-image">
    </div>
</div>

<!-- Main Form -->
<form method="post" enctype="multipart/form-data" id="addstudent" action="{{route('college.student.save')}}" class="w-full" autocomplete="off" novalidate>
    @csrf
    <input type="hidden" name="added_by" value="university">
    <input type="hidden" name="user_id" value="{{$user_id ?? ''}}">
    <input type="hidden" name="is_student" value="1">
    <input type="hidden" name="university_id" value="{{ auth()->guard('university')->id() }}">
    
    <div class="form-main-container">
        
        <!-- Header -->
        <div class="form-header">
		        <!--    <nav class="breadcrumb-container" aria-label="Breadcrumb">
                <ol class="inline-flex items-center">
                    <li class="inline-flex items-center">
                        <a href="{{route('university.dashboard')}}" class="breadcrumb-item">
                            <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                            </svg>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route($route) }}" class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 text-sm font-medium text-base">List</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-400 ml-1 md:ml-2 text-sm font-medium text-base" aria-current="page">{{$type}}</span>
                        </div>
                    </li>
                </ol>
            </nav>-->
			
			     <nav class="breadcrumb-container" style="margin-bottom: 0.75rem;">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <a href="#" class="breadcrumb-item">List</a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>
            <span class="breadcrumb-item active">{{$type}}</span>
        </nav>
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="form-header-title">
                    <div class="form-header-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">
                            {{ isset($user_id) ? 'Edit Student Profile' : 'Add New Student' }}
                        </h1>
                        <p class="page-subtitle">Fill in all required information to {{ isset($user_id) ? 'update' : 'create' }} the student profile</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg border border-gray-200 shadow-sm">
                    <svg class="w-5 h-5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm font-medium text-gray-700">Step <span id="currentStep">1</span> of 6</span>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width: 16.66%"></div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="nav-tabs-wrapper">
            <div class="nav-tabs-container" id="nav-tab" role="tablist">
                
                <button class="nav-links active" id="basic-info-tab" data-tab-target="#basic-info" data-step="1" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Basic Info
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="contact-info-tab" data-tab-target="#contact-info" data-step="2" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Contact
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="therapy-preferences-tab" data-tab-target="#therapy-preferences" data-step="3" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    Preferences
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="session-info-tab" data-tab-target="#session-info" data-step="4" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Availability
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="additional-info-tab" data-tab-target="#additional-info" data-step="5" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Medical Info
                    <span class="tab-badge"></span>
                </button>
                
                <button class="nav-links" id="account-info-tab" data-tab-target="#account-info" data-step="6" type="button" role="tab">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    Account
                    <span class="tab-badge"></span>
                </button>

            </div>
        </div>

        <!-- Tab Content -->
        <div class="tab-content-wrapper" id="nav-tabContent">
            @include('university.students.basic')
            @include('university.students.contact')
            @include('university.students.therapypref')
            @include('university.students.other')
        </div>

    </div>
</form>
<style>
.breadcrumb-container {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
    flex-wrap: wrap;
	font-size: 0.8rem;
}

a.breadcrumb-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #6b7280;
    text-decoration: none;
    font-size: 12.48px;
    font-weight: 500;
    transition: color 0.2s;
}

.page-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0;
}

.page-subtitle {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 0.125rem;
}


.breadcrumb-item:hover {
    color: #0891b2;
}

.breadcrumb-item.active {
    color: #9ca3af;
}

.breadcrumb-separator {
    width: 20px;
    height: 20px;
    color: #d1d5db;
}

</style>
<script>
// ===== GLOBAL VARIABLES =====
let emailExists = false;
let formValidated = {};
const isEditMode = {{ isset($user_id) ? 'true' : 'false' }};

// ===== VALIDATION RULES =====
const ValidationRules = {
    required: (value) => {
        if (value instanceof File) return value.size > 0;
        if (Array.isArray(value)) return value.length > 0;
        return value !== null && value !== undefined && value.toString().trim() !== '';
    },
    email: (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value),
    phone: (value) => /^[0-9]{10,12}$/.test(value.replace(/\D/g, '')),
    alpha: (value) => !value || /^[a-zA-Z\s]+$/.test(value),
    min: (value, param) => {
        if (value instanceof File) return true;
        if (typeof value === 'string') return value.length >= parseInt(param);
        return parseFloat(value) >= parseFloat(param);
    },
    max: (value, param) => {
        if (value instanceof File) return true;
        if (typeof value === 'string') return value.length <= parseInt(param);
        return parseFloat(value) <= parseFloat(param);
    },
    date: (value) => !value || !isNaN(Date.parse(value)),
    age: (value, minAge) => {
        if (!value) return true;
        const dob = new Date(value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) age--;
        return age >= parseInt(minAge);
    },
    image: (value) => {
        if (!value || !(value instanceof File)) return true;
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        return validTypes.includes(value.type);
    },
    filesize: (value, maxSizeKB) => {
        if (!value || !(value instanceof File)) return true;
        const maxSizeBytes = parseInt(maxSizeKB) * 1024;
        return value.size <= maxSizeBytes;
    },
    password: (value) => {
        if (!value) return true;
        return /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/.test(value);
    },
    match: (value, fieldId) => {
        const matchField = document.getElementById(fieldId);
        return matchField && value === matchField.value;
    }
};

const ValidationMessages = {
    required: 'This field is required',
    email: 'Please enter a valid email address',
    phone: 'Please enter a valid phone number (10-12 digits)',
    alpha: 'Only letters are allowed',
    min: 'Minimum {param} characters required',
    max: 'Maximum {param} characters allowed',
    date: 'Please enter a valid date',
    age: 'Must be at least {param} years old',
    image: 'Only JPG, JPEG, PNG files are allowed',
    filesize: 'File size must not exceed {param}KB',
    password: 'Password must meet all requirements',
    match: 'Passwords do not match',
    unique: 'This email is already registered'
};

// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span>${message}</span>
        <button class="ml-4 font-bold" onclick="this.parentElement.remove()">×</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideIn 0.3s ease reverse';
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== FIELD VALIDATION =====
function validateField(field) {
    const rules = field.dataset.validate;
    if (!rules) return true;
    
    const errorEl = document.getElementById(`${field.id}-error`);
    let value = field.type === 'file' ? field.files[0] : field.value;
    let isValid = true;
    let errorMessage = '';
    
    const rulesList = rules.split('|');
    
    for (const rule of rulesList) {
        if (!rule) continue;
        
        const [ruleName, param] = rule.split(':');
        
        if (ruleName === 'unique') continue;
        
        if (ValidationRules[ruleName]) {
            const valid = ValidationRules[ruleName](value, param);
            if (!valid) {
                isValid = false;
                errorMessage = ValidationMessages[ruleName].replace('{param}', param);
                
                if (ruleName === 'filesize') {
                    const sizeInMB = (parseInt(param) / 1024).toFixed(1);
                    errorMessage = `File size must not exceed ${sizeInMB}MB`;
                }
                break;
            }
        }
    }
    
    field.classList.remove('is-invalid', 'is-valid');
    if (value || rules.includes('required')) {
        field.classList.add(isValid ? 'is-valid' : 'is-invalid');
    }
    
    if (errorEl) {
        if (isValid) {
            errorEl.innerHTML = '';
        } else {
            errorEl.innerHTML = `
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ${errorMessage}
            `;
        }
    }
    
    return isValid;
}

// ===== VALIDATE TAB =====
function validateTab(tabId) {
    const tab = document.querySelector(tabId);
    if (!tab) return true;
    
    let isValid = true;
    const fields = tab.querySelectorAll('[data-validate]');
    
    fields.forEach(field => {
        if (!validateField(field)) {
            isValid = false;
        }
    });
    
    // ===== CHECKBOX GROUP VALIDATION =====
    const checkboxGroups = {
        '#therapy-preferences': [
            { name: 'concerns[]', errorId: 'concerns-error', message: 'Please select at least one concern' },
            { name: 'therapist_lang[]', errorId: 'therapist_lang-error', message: 'Please select at least one language' }
        ],
        '#session-info': [
            { name: 'preferred_days[]', errorId: 'preferred_days-error', message: 'Please select at least one day' }
        ],
        '#account-info': [
            { name: 'notifications[]', errorId: 'notifications-error', message: 'Please select at least one notification method' }
        ]
    };
    
    if (checkboxGroups[tabId]) {
        checkboxGroups[tabId].forEach(group => {
            const checked = tab.querySelectorAll(`input[name="${group.name}"]:checked`).length > 0;
            const errorEl = document.getElementById(group.errorId);
            
            if (!checked) {
                isValid = false;
                if (errorEl) {
                    errorEl.innerHTML = `
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        ${group.message}
                    `;
                }
            } else if (errorEl) {
                errorEl.innerHTML = '';
            }
        });
    }
    
    // Update tab badge for errors
    const tabButton = document.querySelector(`[data-tab-target="${tabId}"]`);
    if (tabButton) {
        if (isValid) {
            tabButton.classList.remove('has-error');
            tabButton.classList.add('completed');
        } else {
            tabButton.classList.add('has-error');
            tabButton.classList.remove('completed');
        }
    }
    
    return isValid;
}

// ===== TAB NAVIGATION =====
function showTab(targetId) {
    const tabButtons = document.querySelectorAll('[data-tab-target]');
    const tabContents = document.querySelectorAll('.tab-pane');
    
    tabContents.forEach(content => content.classList.remove('active'));
    tabButtons.forEach(button => button.classList.remove('active'));
    
    const targetTab = document.querySelector(targetId);
    if (targetTab) targetTab.classList.add('active');
    
    const activeButton = document.querySelector(`[data-tab-target="${targetId}"]`);
    if (activeButton) {
        activeButton.classList.add('active');
        const step = parseInt(activeButton.dataset.step) || 1;
        updateProgress(step);
    }
}

function goToNextTab(targetId) {
    const currentTab = document.querySelector('.tab-pane.active');
    const currentTabId = '#' + currentTab.id;
    
    if (!validateTab(currentTabId)) {
        showToast('error', 'Please fill in all required fields correctly');
        return false;
    }
    
    if (currentTabId === '#contact-info' && emailExists) {
        showToast('error', 'This email is already registered. Please use a different email.');
        return false;
    }
    
    showTab(targetId);
    return true;
}

function goToPrevTab(targetId) {
    showTab(targetId);
}

// ===== PROGRESS UPDATE =====
function updateProgress(step) {
    const totalSteps = 6;
    const percentage = (step / totalSteps) * 100;
    
    document.getElementById('progressFill').style.width = percentage + '%';
    document.getElementById('currentStep').textContent = step;
}

// ===== FILE UPLOAD HANDLERS =====
function handleFileSelectWithPreview(input, wrapperId, previewContainerId) {
    const wrapper = document.getElementById(wrapperId);
    const fileName = document.getElementById('photo-file-name');
    const errorEl = document.getElementById(`${input.id}-error`);
    const toggleContainer = document.getElementById('preview-toggle-container');
    const previewImage = document.getElementById('profile-preview-image');
    const previewContainer = document.getElementById(previewContainerId);
    const imageInfo = document.getElementById('profile-image-info');
    const photoLabel = document.getElementById('current-photo-label');
    
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024;
        const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
        
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!validTypes.includes(file.type)) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Only JPG, JPEG, PNG files are allowed
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', 'Please select a valid image file (JPG, JPEG, or PNG)');
            return;
        }
        
        if (file.size > maxSize) {
            if (errorEl) {
                errorEl.innerHTML = `
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    File size (${sizeInMB}MB) exceeds maximum allowed size of 2MB
                `;
            }
            input.value = '';
            wrapper.classList.add('border-red-500');
            showToast('error', `File size (${sizeInMB}MB) exceeds the 2MB limit`);
            return;
        }
        
        wrapper.classList.add('has-file');
        wrapper.classList.remove('border-red-500');
        
        if (fileName) {
            fileName.innerHTML = `
                <span class="text-green-600">✓</span> ${file.name} 
                <span class="text-gray-500">(${sizeInMB}MB)</span>
            `;
        }
        
        if (errorEl) errorEl.innerHTML = '';
        
        if (toggleContainer) toggleContainer.style.display = 'flex';
        
        const reader = new FileReader();
        reader.onload = function(e) {
            if (previewImage) previewImage.src = e.target.result;
            
            if (imageInfo) {
                imageInfo.innerHTML = `
                    ${file.name} 
                    <span class="new-image-badge">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New
                    </span>
                `;
            }
            
            if (photoLabel) {
                photoLabel.innerHTML = 'New image selected';
            }
            
            if (previewContainer && !previewContainer.classList.contains('show')) {
                toggleImagePreview(previewContainerId);
            }
        };
        reader.readAsDataURL(file);
        
        validateField(input);
        showToast('success', 'Image selected successfully');
        
    } else {
        wrapper.classList.remove('has-file', 'border-red-500');
        if (fileName) fileName.textContent = '';
        if (errorEl) errorEl.innerHTML = '';
        
        const existingImage = previewImage ? (previewImage.dataset.original || previewImage.src) : '';
        if (!existingImage || existingImage === '' || existingImage === window.location.href) {
            if (toggleContainer) toggleContainer.style.display = 'none';
            if (previewContainer) previewContainer.classList.remove('show');
        }
    }
}

// ===== IMAGE PREVIEW TOGGLE =====
function toggleImagePreview(containerId) {
    const container = document.getElementById(containerId);
    const toggleBtn = document.getElementById('preview-toggle-btn');
    const btnText = toggleBtn.querySelector('.preview-btn-text');
    
    if (container.classList.contains('show')) {
        container.classList.remove('show');
        toggleBtn.classList.remove('active');
        btnText.textContent = 'View Image';
    } else {
        container.classList.add('show');
        toggleBtn.classList.add('active');
        btnText.textContent = 'Hide Image';
    }
}

// ===== FULLSCREEN FUNCTIONS =====
function openFullscreen(imageId) {
    const modal = document.getElementById('fullscreen-modal');
    const fullscreenImage = document.getElementById('fullscreen-image');
    const sourceImage = document.getElementById(imageId);
    
    if (sourceImage && sourceImage.src) {
        fullscreenImage.src = sourceImage.src;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeFullscreen() {
    const modal = document.getElementById('fullscreen-modal');
    modal.classList.remove('show');
    document.body.style.overflow = '';
}

// ===== STATE/CITY FUNCTIONS =====
function changeState(iso) {
    if (!iso || !iso.value) return;
    
    const formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                      document.querySelector('input[name="_token"]')?.value;
    
    formData.append('_token', csrfToken);
    formData.append('type', 'state');
    formData.append('iso', iso.value);

    fetch("{{ route('usgetstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.states) {
            const stateSelect = document.getElementById("state");
            stateSelect.innerHTML = '<option value="">-- Select State --</option>';
            data.data.states.forEach(state => {
                const option = document.createElement("option");
                option.value = state.iso2;
                option.textContent = state.name;
                stateSelect.appendChild(option);
            });
        }
    })
    .catch(err => console.error(err));
}

function changeCity(state_code) {
    if (!state_code || !state_code.value) return;
    
    const formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                      document.querySelector('input[name="_token"]')?.value;

    formData.append('_token', csrfToken);
    formData.append('type', 'city');
    formData.append('iso', state_code.value);

    fetch("{{ route('usgetstatecity') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data.cities) {
            const citySelect = document.getElementById("city");
            citySelect.innerHTML = '<option value="">-- Select City --</option>';
            
            data.data.cities.forEach(city => {
                const option = document.createElement("option");
                option.value = city.name;
                option.textContent = city.name;
                citySelect.appendChild(option);
            });
        }
    })
    .catch(err => console.error(err));
}

// ===== SAVE TAB DATA =====
function saveTabData(tabId) {
    if (!validateTab('#' + tabId)) {
        showToast('error', 'Please correct the errors before saving');
        return;
    }
    
    const form = document.getElementById('addstudent');
    const formData = new FormData(form);
    formData.append('tab_clicked', tabId);

    fetch("{{ route('college.student.save') }}", {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message || 'Saved successfully!');
        } else {
            showToast('error', data.message || 'Failed to save');
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred while saving');
        console.error(error);
    });
}

// ===== CHECKBOX TOGGLE =====
function toggleCheckboxItem(checkbox) {
    const item = checkbox.closest('.checkbox-item');
    if (item) {
        item.classList.toggle('checked', checkbox.checked);
    }
    
    // Clear error when checkbox is checked
    const checkboxName = checkbox.name;
    if (checkboxName) {
        const errorId = checkboxName.replace('[]', '') + '-error';
        const errorEl = document.getElementById(errorId);
        
        // Check if at least one checkbox with this name is checked
        const checkedCount = document.querySelectorAll(`input[name="${checkboxName}"]:checked`).length;
        
        if (checkedCount > 0 && errorEl) {
            errorEl.innerHTML = '';
        }
    }
}

// ===== PASSWORD FUNCTIONS =====
// function togglePassword(inputId) {
    // const input = document.getElementById(inputId);
    // input.type = input.type === 'password' ? 'text' : 'password';
// }

function checkPasswordStrength(password) {
    const bars = document.querySelectorAll('.password-strength-bar');
    const requirements = {
        length: password.length >= 8,
        upper: /[A-Z]/.test(password),
        lower: /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        symbol: /[@$!%*?&]/.test(password)
    };
    
    Object.keys(requirements).forEach(req => {
        const el = document.getElementById(`req-${req}`);
        if (el) {
            const icon = el.querySelector('.req-icon');
            if (requirements[req]) {
                el.classList.add('text-green-600');
                el.classList.remove('text-gray-500');
                if (icon) icon.textContent = '✓';
            } else {
                el.classList.remove('text-green-600');
                el.classList.add('text-gray-500');
                if (icon) icon.textContent = '○';
            }
        }
    });
    
    const strength = Object.values(requirements).filter(Boolean).length;
    
    bars.forEach((bar, index) => {
        bar.classList.remove('weak', 'medium', 'strong');
        if (index < strength) {
            if (strength <= 2) bar.classList.add('weak');
            else if (strength <= 3) bar.classList.add('medium');
            else bar.classList.add('strong');
        }
    });
    
    return strength;
}

function checkPasswordMatch() {
    const pass = document.getElementById('password');
    const confirm = document.getElementById('password_confirmation');
    const status = document.getElementById('password-match-status');
    const submitBtn = document.getElementById('submitBtn');
    
    if (!pass || !confirm) return;
    
    if (!pass.value || !confirm.value) {
        if (status) status.innerHTML = '';
        confirm.classList.remove('is-valid', 'is-invalid');
        if (submitBtn) submitBtn.disabled = false;
        return;
    }
    
    if (pass.value === confirm.value) {
        confirm.classList.add('is-valid');
        confirm.classList.remove('is-invalid');
        if (submitBtn) submitBtn.disabled = false;
        if (status) {
            status.innerHTML = '<span class="success-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Passwords match</span>';
        }
    } else {
        confirm.classList.add('is-invalid');
        confirm.classList.remove('is-valid');
        if (submitBtn) submitBtn.disabled = true;
        if (status) {
            status.innerHTML = '<span class="error-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Passwords do not match</span>';
        }
    }
}

// ===== EMAIL VALIDATION =====
let emailTimer = null;
function checkEmailExists(email) {
    const emailInput = document.getElementById('email');
    const status = document.getElementById('email-status');
    
    if (!email || !email.includes('@')) {
        emailExists = false;
        if (status) status.innerHTML = '';
        return;
    }
    
    clearTimeout(emailTimer);
    emailTimer = setTimeout(() => {
        fetch("{{ route('check.email') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            },
            body: JSON.stringify({ 
                email: email, 
                user_id: document.querySelector('input[name="user_id"]')?.value || '' 
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.exists) {
                emailExists = true;
                emailInput.classList.add('is-invalid');
                emailInput.classList.remove('is-valid');
                if (status) {
                    status.innerHTML = '<span class="error-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Email already registered</span>';
                }
            } else {
                emailExists = false;
                emailInput.classList.add('is-valid');
                emailInput.classList.remove('is-invalid');
                if (status) {
                    status.innerHTML = '<span class="success-message"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Email available</span>';
                }
            }
        })
        .catch(err => console.error(err));
    }, 500);
}

// ===== FORM SUBMISSION =====
document.getElementById('addstudent').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const tabs = ['#basic-info', '#contact-info', '#therapy-preferences', '#session-info', '#additional-info', '#account-info'];
    let allValid = true;
    let firstInvalidTab = null;
    
    tabs.forEach(tabId => {
        if (!validateTab(tabId)) {
            allValid = false;
            if (!firstInvalidTab) firstInvalidTab = tabId;
        }
    });
    
    if (emailExists) {
        allValid = false;
        firstInvalidTab = firstInvalidTab || '#contact-info';
        showToast('error', 'Please use a different email address');
    }
    
    if (!allValid) {
        showTab(firstInvalidTab);
        showToast('error', 'Please fill in all required fields correctly');
        return;
    }
    
    // Submit form via AJAX
    const formData = new FormData(this);
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = `
        <svg class="animate-spin h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Processing...</span>
    `;
    
    fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}",
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message || 'Student saved successfully!');
            setTimeout(() => {
                window.location.href = "{{ route('college.students.index') }}";
            }, 1500);
        } else {
            showToast('error', data.message || 'An error occurred');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    })
    .catch(error => {
        showToast('error', 'An error occurred. Please try again.');
        console.error(error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Tab click handlers
    document.querySelectorAll('[data-tab-target]').forEach(button => {
        button.addEventListener('click', function() {
            showTab(this.dataset.tabTarget);
        });
    });
    
    // Initialize first tab
    showTab('#basic-info');
    updateProgress(1);
    
    // Field validation on blur
    document.querySelectorAll('[data-validate]').forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        field.addEventListener('input', () => {
            field.classList.remove('is-invalid');
            const errorEl = document.getElementById(`${field.id}-error`);
            if (errorEl) errorEl.innerHTML = '';
        });
    });
    
    // Checkbox change handlers - clear error on change
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            toggleCheckboxItem(this);
        });
        
        // Initialize checked state
        if (checkbox.checked) {
            const item = checkbox.closest('.checkbox-item');
            if (item) item.classList.add('checked');
        }
    });
    
    // Phone number formatting
    const phoneInput = document.getElementById('phone_number');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 12);
        });
    }
    
    // DOB validation - minimum 5 years old
    const dobInput = document.getElementById('dob');
    if (dobInput) {
        const today = new Date();
        const minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());
        const maxDate = new Date(today.getFullYear() - 5, today.getMonth(), today.getDate());
        dobInput.setAttribute('min', minDate.toISOString().split('T')[0]);
        dobInput.setAttribute('max', maxDate.toISOString().split('T')[0]);
        
        dobInput.addEventListener('change', function() {
            const selected = new Date(this.value);
            if (selected > maxDate) {
                showToast('error', 'Student must be at least 5 years old');
                this.value = '';
            }
        });
    }
    
    // File upload click handlers
    document.querySelectorAll('.file-upload-wrapper').forEach(wrapper => {
        wrapper.addEventListener('click', function(e) {
            if (e.target.tagName !== 'INPUT') {
                const input = this.querySelector('input[type="file"]');
                if (input) input.click();
            }
        });
    });
    
    // Close fullscreen on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFullscreen();
        }
    });
    
    // Store original image src for reference
    const previewImage = document.getElementById('profile-preview-image');
    if (previewImage && previewImage.src) {
        previewImage.dataset.original = previewImage.src;
    }
    
    // Password fields - only show password requirements when editing (no existing username)
    const passwordField = document.getElementById('password');
    if (passwordField) {
        passwordField.addEventListener('input', function() {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });
    }
    
    const confirmField = document.getElementById('password_confirmation');
    if (confirmField) {
        confirmField.addEventListener('input', checkPasswordMatch);
    }
});


</script>

