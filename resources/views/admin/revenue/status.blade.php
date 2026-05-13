<div class="tab-pane" id="status" role="tabpanel">
    
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="section-title">Status & Remarks</h3>
                <p class="section-subtitle">Set university status and add notes</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5">

            <!-- College Status -->
            <div class="form-group md:max-w-md">
                <label class="form-label" for="college_status">
                    University Status <span class="text-gray-400">(optional)</span>
                </label>
                <select name="college_status" 
                        id="college_status" 
                        class="form-input">
                    <option value="Active" {{ old('college_status', $college->college_status ?? 'Active') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('college_status', $college->college_status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="Pending" {{ old('college_status', $college->college_status ?? '') == 'Pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="Suspended" {{ old('college_status', $college->college_status ?? '') == 'Suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                <div class="error-message" id="college_status-error"></div>
                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex gap-2">
                        <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div class="text-sm text-blue-700">
                            <p class="font-semibold mb-1">Status Guidelines:</p>
                            <ul class="list-disc list-inside space-y-1 text-xs">
                                <li><strong>Active:</strong> University is operational and accessible</li>
                                <li><strong>Inactive:</strong> Temporarily disabled</li>
                                <li><strong>Pending:</strong> Awaiting verification/approval</li>
                                <li><strong>Suspended:</strong> Blocked due to policy violations</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Remarks -->
            <div class="form-group">
                <label class="form-label" for="remarks">
                    Remarks / Internal Notes <span class="text-gray-400">(optional)</span>
                </label>
                <textarea name="remarks" 
                          id="remarks"
                          rows="5"
                          class="form-input"
                          placeholder="Enter any internal notes, comments, or special instructions about this university..."
                          data-validate="max:1000">{{ old('remarks', $college->remarks ?? '') }}</textarea>
                <div class="error-message" id="remarks-error"></div>
                <div class="flex justify-between mt-1">
                    <small class="text-gray-500 text-xs">
                        Optional field for admin use only
                    </small>
                    <small class="text-gray-500 text-xs" id="remarks-counter">
                        <span id="remarks-count">{{ strlen(old('remarks', $college->remarks ?? '')) }}</span>/1000
                    </small>
                </div>
            </div>

        </div>

        <!-- Summary Box -->
        <div class="mt-6 p-4 bg-gradient-to-r from-cyan-50 to-blue-50 border border-cyan-200 rounded-lg">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-cyan-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-gray-800 mb-2">Ready to Submit</h4>
                    <p class="text-sm text-gray-600 mb-3">
                        Review all information before submitting. You can edit these details later from the university management section.
                    </p>
                    <div class="flex flex-wrap gap-2 text-xs">
                        <span class="px-2 py-1 bg-white rounded border border-cyan-200 text-cyan-700">
                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Basic Info
                        </span>
                        <span class="px-2 py-1 bg-white rounded border border-cyan-200 text-cyan-700">
                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Contact Details
                        </span>
                        <span class="px-2 py-1 bg-white rounded border border-cyan-200 text-cyan-700">
                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Address
                        </span>
                        <span class="px-2 py-1 bg-white rounded border border-cyan-200 text-cyan-700">
                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Login Credentials
                        </span>
                        <span class="px-2 py-1 bg-white rounded border border-cyan-200 text-cyan-700">
                            <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Documents
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="form-actions">
        <div class="form-actions-left">
            <button type="button" class="btn btn-secondary" onclick="goToPrevTab('#documents')">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Previous
            </button>
        </div>
        <div class="form-actions-right">
            <a href="{{ route('college.index') }}" class="btn btn-secondary">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Cancel
            </a>
            <button type="submit" class="btn btn-success" id="submitBtn">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ isset($college) ? 'Update University' : 'Create University' }}
            </button>
        </div>
    </div>
</div>

<script>
// Character counter for remarks
document.addEventListener('DOMContentLoaded', function() {
    const remarksField = document.getElementById('remarks');
    const remarksCount = document.getElementById('remarks-count');
    
    if (remarksField && remarksCount) {
        remarksField.addEventListener('input', function() {
            remarksCount.textContent = this.value.length;
            
            if (this.value.length > 1000) {
                remarksCount.classList.add('text-red-600');
                remarksCount.classList.remove('text-gray-500');
            } else {
                remarksCount.classList.remove('text-red-600');
                remarksCount.classList.add('text-gray-500');
            }
        });
    }
});
</script>