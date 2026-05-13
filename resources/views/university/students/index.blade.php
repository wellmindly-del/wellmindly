@extends('university.unitemplate.layout')
@section('title', 'Students List - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{ asset('public/assets/css/university/common.css') }}">
@endsection

@section('content')

<!-- Toast Container -->
<div id="toast-container" class="toast-container"></div>

<!-- Main Page Container -->
<div class="page-container">
    <div class="page-content">
        
        {{-- Page Header Card --}}
        <div class="page-header-card">
            {{-- Breadcrumb --}}
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    <span>Home</span>
                </a>
                <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                </svg>
                <span class="breadcrumb-item active">
                    <span>Student List</span>
                </span>
            </nav>

            {{-- Page Title Section --}}
            <div class="page-title-section"> 
                <div class="page-title-wrapper">
                    <div class="page-icon primary">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="page-title">Students List</h1>
                        <p class="page-subtitle">Manage and view all registered students</p>
                    </div>
                </div>

                <div class="header-actions">
                    <div class="stats-badge">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        {{ isset($students) ? count($students) : 0 }} Students
                    </div>

                    <div class="search-box">
                        <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" id="tableSearch" class="search-input" placeholder="Search students...">
                    </div>

                    <a href="{{ route('add.student') }}" class="btn btn-indigo" title="Add Student">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Add Student
                    </a>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="table-card">
            <div class="table-wrapper">
                <table class="data-table" id="search-table">
                    <thead>
                        <tr>
                            <th class="text-center">SR. NO.</th>
                            <th>Profile</th>
                            <th>Student Name</th>
							<th class="text-center">Risk Level</th>
                            <th class="text-center">Phone Number</th>
                            <th>Email</th>
                            <th class="text-center">Added By</th>
                            <th class="text-center">Gender</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($students) && count($students) > 0)
                            @foreach($students as $student)
                            <tr>
                                {{-- SR. NO. --}}
                                <td class="text-center">{{ $loop->iteration }}</td>

                                {{-- Profile Photo --}}
                                <td>
                                    <div class="student-avatar-wrapper">
                                        @if($student->profile_photo)
                                            <img class="student-avatar-img" 
                                                 src="{{ asset('public') }}/{{ $student->profile_photo }}" 
                                                 alt="{{ $student->full_name ?? 'Student' }}">
                                        @else
                                            <div class="student-avatar">
                                                {{ strtoupper(substr($student->full_name ?? 'U', 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                {{-- Student Name --}}
                                <td>
                                    <div class="student-name-cell">
                                        <span class="student-name">{{ $student->full_name ?? 'N/A' }}</span>
                                    </div>
                                </td>
								
								 
        {{-- Risk Level --}}
<td class="text-center">
    @php
        $latestAssessment = \App\Models\Assessment::where('user_id', $student->user_id)
                            ->latest()
                            ->first();
        $riskLevel = strtolower($latestAssessment->risk_level ?? 'Not Attempt');

        $colors = [
            'high' => '#dc3545',
            'moderate' => '#fd7e14',
            'low' => '#0d6efd',
            'well' => '#198754',
        ];

        $selectedColor = $colors[$riskLevel] ?? '#6c757d';
    @endphp

    <select 
        class="risk-dropdown form-select form-select-sm fw-semibold text-white border-0"
        data-user="{{ $student->user_id }}"
        style="background-color: {{ $selectedColor }}; border-radius: 7px; padding: 2px 5px; cursor: pointer; color:white; font-size: 11px !important; width:102px;">
        
        <option value="high" {{ $riskLevel == 'high' ? 'selected' : '' }}>🔴 High</option>
        <option value="moderate" {{ $riskLevel == 'moderate' ? 'selected' : '' }}>🟠 Moderate</option>
        <option value="low" {{ $riskLevel == 'low' ? 'selected' : '' }}>🔵 Low</option>
        <option value="well" {{ $riskLevel == 'well' ? 'selected' : '' }}>🟢 Well</option>
    </select>
</td>

                                {{-- Phone Number --}}
                                <td class="text-center">
                                    @if($student->phone_number)
                                        <!-- <span class="phone-badge">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                            {{ $student->phone_number }}
                                        </span> -->

                                            {{ $student->phone_number }}
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>

                                {{-- Email --}}
                                <td>
                                    @if($student->user->email ?? null)
                                        <!-- <a href="mailto:{{ $student->user->email }}" class="email-link">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $student->user->email }}
                                        </a> -->
                                        {{ $student->user->email }}
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>

                                {{-- Added By --}}
                                <td class="text-center">
                                    <span class="gender-male gender-badge capitalize">{{ $student->added_by ?? 'N/A' }}</span>
                                </td>

                                {{-- Gender --}}
                                <td class="text-center">
                                    @if($student->gender)
                                        <span class="gender-badge {{ strtolower($student->gender) == 'male' ? 'gender-male' : 'gender-female' }}">
                                            @if(strtolower($student->gender) == 'male')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                            @else
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                            @endif
                                            {{ ucfirst($student->gender) }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>

                                {{-- Status Toggle --}}
                                <td class="text-center">
                                    <label class="status-toggle">
                                        <input type="checkbox" 
                                               class="toggle-user-status" 
                                               data-id="{{ $student->user_id }}"
                                               {{ $student->status == 1 ? 'checked' : '' }}>
                                        <span class="toggle-slider"></span>
                                    </label>
                                </td>

                                {{-- Actions --}}
                                <td class="text-center">
                                    <div class="action-btn-group">
                                        {{-- Edit Button --}}
                                        <a href="{{ route('add.student', ['id' => $student->user_id]) }}" 
                                           class="btn-action btn-view" 
                                           title="Edit Student">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>

                                        {{-- Delete Button --}}
                                        <form action="{{ route('college.students.delete', $student->user_id ?? $student->id) }}"
                                              method="POST"
                                              class="inline-form"
                                              onsubmit="return confirmDelete(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn-action btn-delete" 
                                                    title="Delete Student">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="9">
                                    <div class="no-data">
                                        <div class="no-data-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                            </svg>
                                        </div>
                                        <h3 class="no-data-title">No students found</h3>
                                        <p class="no-data-subtitle">Add your first student to get started</p>
                                        <a href="{{ route('add.student') }}" class="btn btn-primary mt-4">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                            </svg>
                                            Add Student
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

{{-- Additional Styles for this page --}}
<style>
/* Student Avatar */
.student-avatar-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
}

.student-avatar-img {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--color-gray-200);
}

.student-avatar {
    width: 44px;
    height: 44px;
}

/* Student Name Cell */
.student-name-cell {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.student-name-cell .student-name {
    font-weight: 600;
    color: var(--color-gray-800);
}

/* Phone Badge */
.phone-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 0.375rem 0.75rem;
    background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
    color: #4338ca;
    font-size: 0.8125rem;
    font-weight: 500;
    border-radius: 0.5rem;
    border: 1px solid #a5b4fc;
}

.phone-badge svg {
    width: 14px;
    height: 14px;
}

/* Email Link */
.email-link {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    color: var(--color-primary);
    font-size: var(--base-size);
    text-decoration: none;
    transition: color var(--transition-normal);
}

.email-link:hover {
    color: var(--color-primary-dark);
    text-decoration: underline;
}

.email-link svg {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}

/* Gender Badge */
.gender-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.375rem;
    padding: 2px 5px;
    font-size: 0.75rem;
    font-weight: 600;
    border-radius: var(--radius-full);
}

.gender-badge svg {
    width: 14px;
    height: 14px;
}

.gender-male {
    background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color: #1e40af;
    border: 1px solid #93c5fd;
}

.gender-female {
    background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%);
    color: #9d174d;
    border: 1px solid #f9a8d4;
}

/* Status Toggle Switch */
.status-toggle {
    position: relative;
    display: inline-block;
    width: 50px;
    height: 26px;
    cursor: pointer;
}

.status-toggle input {
    opacity: 0;
    width: 0;
    height: 0;
}

.toggle-slider {
    position: absolute;
    cursor: pointer;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
    border: 1px solid #fca5a5;
    transition: all 0.3s ease;
    border-radius: 26px;
}

.toggle-slider:before {
    position: absolute;
    content: "";
    height: 20px;
    width: 20px;
    left: 2px;
    bottom: 2px;
    background-color: white;
    transition: all 0.3s ease;
    border-radius: 50%;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.status-toggle input:checked + .toggle-slider {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    border-color: #6ee7b7;
}

.status-toggle input:checked + .toggle-slider:before {
    transform: translateX(24px);
    background: var(--color-success);
}

.status-toggle:hover .toggle-slider {
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
}

/* Delete Button */
.btn-delete {
    background: var(--gradient-danger);
    color: var(--color-white);
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
}

.btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Inline Form */
.inline-form {
    display: inline;
}

/* Additional margin utility */
.mt-4 {
    margin-top: 1rem;
}
</style>

<script>
document.addEventListener('change', function(e) {

    if (e.target && e.target.classList.contains('risk-dropdown')) {

        let userId = e.target.dataset.user;
        let riskLevel = e.target.value;

        fetch('{{ route("university.updateStudentRisk") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                user_id: userId,
                risk_level: riskLevel
            })
        })
        .then(res => res.json())
        .then(data => {

            if(data.status){

                // Background color change
                const colors = {
                    high: '#dc3545',
                    moderate: '#fd7e14',
                    low: '#0d6efd',
                    well: '#198754'
                };

                e.target.style.backgroundColor = colors[riskLevel] || '#6c757d';

                showToast('success', data.message);

            } else {
                showToast('error', data.message);
            }

        })
        .catch(err => {
            showToast('error', 'Something went wrong');
            console.error(err);
        });

    }

});
</script>

<script>
// ===== TOAST NOTIFICATIONS =====
function showToast(type, message) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        error: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
        warning: '<svg class="toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>'
    };
    
    toast.innerHTML = `
        ${icons[type] || icons.error}
        <span class="toast-message">${message}</span>
        <button class="toast-close" onclick="this.parentElement.remove()">&times;</button>
    `;
    
    container.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, 5000);
}

// ===== DELETE CONFIRMATION =====
function confirmDelete(event, form) {
    event.preventDefault();
    
    if (confirm('Are you sure you want to delete this student? This action cannot be undone.')) {
        form.submit();
    }
    return false;
}

// ===== TABLE SEARCH =====
document.getElementById('tableSearch').addEventListener('input', function() {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('.data-table tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        const isNoDataRow = row.querySelector('.no-data');
        
        if (!isNoDataRow) {
            row.style.display = text.includes(term) ? '' : 'none';
        }
    });
});

// ===== STATUS TOGGLE =====
document.querySelectorAll('.toggle-user-status').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const id = this.dataset.id;
        const status = this.checked ? 1 : 0;
        const toggleElement = this;
        
        // Optimistic UI update
        toggleElement.disabled = true;
        
        fetch("{{ route('university.user.status.toggle') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                id: id,
                status: status
            })
        })
        .then(response => response.json())
        .then(data => {
            toggleElement.disabled = false;
            
            if (data.success) {
                showToast('success', status ? 'Student activated successfully' : 'Student deactivated successfully');
            } else {
                // Revert toggle on failure
                toggleElement.checked = !status;
                showToast('error', 'Failed to update status');
            }
        })
        .catch(error => {
            toggleElement.disabled = false;
            toggleElement.checked = !status;
            showToast('error', 'Network error. Please try again.');
            console.error('Error:', error);
        });
    });
});


// ===== INITIALIZATION =====
document.addEventListener('DOMContentLoaded', function() {
    // Show Laravel session messages
    @if(session('success'))
        showToast('success', "{{ session('success') }}");
    @endif

    @if(session('error'))
        showToast('error', "{{ session('error') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            showToast('error', "{{ $error }}");
        @endforeach
    @endif
});
</script>

@endsection