<div class="tab-pane" id="login" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Login Credentials</h3>
                <p class="section-subtitle">Set up login access for the university</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Username -->
            <div class="form-group">
                <label class="form-label" for="username">
                    Username <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="username" 
                       id="username"
                       class="form-input"
                       placeholder="Enter username"
                       autocomplete="off"
                       value="{{ old('username', $college->username ?? '') }}"
                       data-validate="alphanumeric">
                <div class="error-message" id="username-error"></div>
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">
                    Password 
                    @if(isset($college))
                        <span class="text-gray-400">(leave blank to keep current)</span>
                    @else
                        <span class="text-gray-400">(optional)</span>
                    @endif
                </label>
                <div class="password-wrapper relative">
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-input pr-10"
                           placeholder="Enter password"
                           autocomplete="new-password">
                    <button type="button" 
                            class="password-toggle absolute right-3 top-1/2 -translate-y-1/2"
                            onclick="togglePassword('password')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <div class="error-message" id="password-error"></div>
                @if(isset($college) && $college->password)
                    <small class="text-gray-500 text-xs mt-1 block">
                        Current password is set. Leave blank to keep existing password.
                    </small>
                @endif
            </div>

            <!-- Login Status -->
            <div class="form-group">
                <label class="form-label" for="login_status">
                    Login Status <span class="text-gray-400">(optional)</span>
                </label>
                <select name="login_status" 
                        id="login_status" 
                        class="form-input">
                    <option value="Active" {{ old('login_status', $college->login_status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('login_status', $college->login_status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                <div class="error-message" id="login_status-error"></div>
            </div>

            <!-- Email Suffix -->
            <div class="form-group">
                <label class="form-label" for="email_suffix">
                    Email Suffix <span class="text-gray-400">(optional)</span>
                </label>
                <input type="text" 
                       name="email_suffix" 
                       id="email_suffix"
                       class="form-input"
                       placeholder="@university.edu"
                       value="{{ old('email_suffix', $college->email_suffix ?? '') }}"
                       data-validate="max:50">
                <div class="error-message" id="email_suffix-error"></div>
                <small class="text-gray-500 text-xs mt-1 block">
                    Example: <strong>@university.edu</strong> (students must use this suffix for email)
                </small>
            </div>

        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#address')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <button type="button" class="btn btn-primary" onclick="goToNextTab('#documents')">
                Next Step
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>