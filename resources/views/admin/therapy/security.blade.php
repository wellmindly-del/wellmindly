<div class="tab-pane" id="security-info" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Account Security</h3>
                <p class="section-subtitle">Set up login credentials for the therapist</p>
            </div>
        </div>

        <input type="hidden" name="user_id" value="{{ $thdetails->userid ?? '' }}">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">
                    Password {{ empty($thdetails->password) ? '' : '' }}<span class="required">{{ empty($thdetails->password) ? '*' : '' }}</span>
                </label>
                <div class="password-wrapper">
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-input !pr-12"
                           placeholder="{{ isset($thdetails->password) ? 'Leave blank to keep current' : 'Enter password' }}"
                           autocomplete="new-password"
                           data-validate="{{ empty($thdetails->password) ? 'required|min:8|' : '' }}password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <div class="password-strength" id="password-strength">
                    <div class="password-strength-bar"></div>
                    <div class="password-strength-bar"></div>
                    <div class="password-strength-bar"></div>
                    <div class="password-strength-bar"></div>
                </div>
                <p class="text-xs text-gray-500 mt-1" id="password-hint">Min 8 characters with uppercase, lowercase, number & symbol</p>
                <div class="error-message" id="password-error"></div>
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label class="form-label" for="password_confirmation">
                    Confirm Password {{ empty($thdetails->userid) ? '' : '' }}<span class="required">{{ empty($thdetails->userid) ? '*' : '' }}</span>
                </label>
                <div class="password-wrapper">
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           class="form-input !pr-12"
                           placeholder="Confirm password"
                           autocomplete="new-password"
                           data-validate="{{ empty($thdetails->userid) ? 'required|' : '' }}match:password">
                    <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <div id="password-match-status"></div>
                <div class="error-message" id="password_confirmation-error"></div>
            </div>

        </div>

        <!-- Password Requirements Info -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
            <h4 class="text-sm font-medium text-blue-800 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Password Requirements
            </h4>
            <ul class="text-sm text-blue-700 space-y-1 ml-6">
                <li id="req-length" class="flex items-center gap-2">
                    <span class="req-icon">○</span> At least 8 characters
                </li>
                <li id="req-upper" class="flex items-center gap-2">
                    <span class="req-icon">○</span> One uppercase letter
                </li>
                <li id="req-lower" class="flex items-center gap-2">
                    <span class="req-icon">○</span> One lowercase letter
                </li>
                <li id="req-number" class="flex items-center gap-2">
                    <span class="req-icon">○</span> One number
                </li>
                <li id="req-symbol" class="flex items-center gap-2">
                    <span class="req-icon">○</span> One special character (@$!%*?&)
                </li>
            </ul>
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
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#additional-info')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <button type="submit" id="submitBtn" class="btn btn-primary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ isset($user_id) ? 'Update Counsellor' : 'Create Counsellor' }}
            </button>
        </div>
    </div>
</div>