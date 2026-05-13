@extends('university.unitemplate.layout')

@section('title', 'My Profile - Well Mindly')

@section('content')
<style>

    .page-header-card {
        background: linear-gradient(135deg, #f0fdff 0%, #ffffff 50%, #fdf2f8 100%);
        border-radius: 0.75rem;
        box-shadow: var(--shadow-md);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e5e7eb;
    }
	
    .breadcrumb-container {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        margin-bottom: 0.75rem;
    }

    .breadcrumb-item {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        color: #6b7280;
        font-size: 0.8rem;
        transition: color 0.2s;
        text-decoration: none;
    }

    .breadcrumb-item:hover {
        color: var(--primary-cyan);
    }

    .breadcrumb-item.active {
        color: #9ca3af;
    }

    .breadcrumb-item svg {
        width: 16px;
        height: 16px;
    }

    .breadcrumb-separator {
        width: 14px;
        height: 14px;
        color: #9ca3af;
    }
	
	    .page-title-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .page-title-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(6, 182, 212, 0.3);
    }

    .page-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* ya contain use kar sakte ho */
    border-radius: 12px;
}

    .page-icon svg {
        width: 24px;
        height: 24px;
        color: #ffffff;
    }

    .page-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: var(--base-size);
        color: #6b7280;
        margin-top: 0.125rem;
    }
	
	    .page-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }

    .page-subtitle {
        font-size: 0.8rem;
        color: #6b7280;
        margin-top: 0.125rem;
    }

	</style> 
<main>

{{-- Page Header --}}
<div class="page-header-card">

    {{-- Breadcrumb --}}
    <nav class="breadcrumb-container mb-4" aria-label="Breadcrumb">
        <a href="{{ route('university.dashboard') }}" class="breadcrumb-item">
            <svg fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
            </svg>
            Home
        </a>

        <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
        </svg>

        <span class="breadcrumb-item active">University Profile</span>
    </nav>

    {{-- Header Content --}}
    <div class="flex items-center justify-between flex-wrap gap-4">

        {{-- LEFT: Logo + Info --}}
        <div class="flex items-center gap-4">

            {{-- Logo --}}
            <div class="page-icon">
                @if($college->college_logo)
                    <img src="{{ asset('public/'.$college->college_logo) }}"
                         class="">
                @else
                    <div class="">
                        <i class="fa-solid fa-building-columns text-3xl text-cyan-600"></i>
                    </div>
                @endif
            </div>

            {{-- Title --}}
            <div>
                <h1 class="page-title">{{ $college->college_name }}</h1>

                <p class="page-subtitle">
                    {{ $college->college_type }} College · {{ $college->college_category }}
                </p>

                <span class="inline-block mt-2 px-3 py-1 text-xs rounded-full font-medium
                    {{ $college->college_status == 'Active'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700' }}">
                    {{ $college->college_status }}
                </span>
            </div>

        </div>

        {{-- RIGHT: 2FA Toggle --}}
        <div>
            <form method="POST" action="{{ route('university.2fa.toggle') }}">
                @csrf
                <input type="hidden" name="two_factor_enabled"
                       value="{{ $college->two_factor_enabled ? '0' : '1' }}">

                <label class="flex items-center gap-3 cursor-pointer">

                    <span class="text-sm font-medium text-gray-700">
                        Two Factor Authentication
                    </span>

                    <div class="relative w-11 h-6 rounded-full transition-all duration-300
                        {{ $college->two_factor_enabled ? 'bg-green-500' : 'bg-gray-300' }}">

                        <div class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full shadow-md transition-all duration-300"
                             style="transform: translateX({{ $college->two_factor_enabled ? '20px' : '0' }});">
                        </div>

                    </div>

                </label>
            </form>
        </div>

    </div>
</div>
    {{-- BASIC INFORMATION --}}
    <div class="bg-gray-50 rounded-2xl shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-cyan-700 mb-6">
            <i class="fa-solid fa-circle-info mr-2"></i>Basic Information
        </h3>

        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                'Short Name' => $college->short_name,
                'University Code' => $college->college_code,
                'Established Year' => $college->established_year,
                'Category' => $college->college_category,
                'Affiliated University' => $college->affiliated_university,
                'Accreditation' => $college->accreditation,
				'Email Suffix' => $college->email_suffix,
            ] as $label => $value)
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ $label }}</label>
                    <input readonly
                        class="w-full rounded-lg border border-gray-300 p-2 text-sm bg-gray-50"
                        value="{{ $value ?? '-' }}">
                </div>
            @endforeach
        </div>
    </div>

    {{-- CONTACT DETAILS --}}
    <div class="bg-gray-50 rounded-2xl shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-cyan-700 mb-6">
            <i class="fa-solid fa-phone mr-2"></i>Contact Details
        </h3>

        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                'Official Email' => $college->official_email,
                'Alternate Email' => $college->alternate_email,
                'Phone' => $college->phone,
                'Alternate Phone' => $college->alternate_phone,
                'Website' => $college->website,
                'Fax' => $college->fax,
            ] as $label => $value)
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ $label }}</label>
                    <input readonly
                        class="w-full rounded-lg border border-gray-300 p-2 text-sm bg-gray-50"
                        value="{{ $value ?? '-' }}">
                </div>
            @endforeach
        </div>
    </div>

    {{-- ADDRESS --}}
    <div class="bg-gray-50 rounded-2xl shadow p-6 mb-8">
        <h3 class="text-lg font-semibold text-cyan-700 mb-6">
            <i class="fa-solid fa-location-dot mr-2"></i>Address
        </h3>

        <div class="grid md:grid-cols-3 gap-4">
            @foreach([
                'City' => $college->city,
                'District' => $college->district,
                'State' => $college->state,
                'Country' => $college->country,
                'Pincode' => $college->pincode,
            ] as $label => $value)
                <div>
                    <label class="block mb-1 text-sm font-medium text-gray-700">{{ $label }}</label>
                    <input readonly
                        class="w-full rounded-lg border border-gray-300 p-2 text-sm bg-gray-50"
                        value="{{ $value ?? '-' }}">
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            <label class="block mb-1 text-sm font-medium text-gray-700">Full Address</label>
            <textarea readonly rows="2"
                class="w-full rounded-lg border border-gray-300 p-2 text-sm bg-gray-50">
{{ $college->address_line1 }} {{ $college->address_line2 }}
            </textarea>
        </div>
    </div>

    {{-- DOCUMENTS --}}
    <div class="bg-gray-50 rounded-2xl shadow p-6">
        <h3 class="text-lg font-semibold text-cyan-700 mb-4">
            <i class="fa-solid fa-file-lines mr-2"></i>Documents
        </h3>

        @if($college->affiliation_certificate)
            <a href="{{ asset('public/'.$college->affiliation_certificate) }}"
               target="_blank"
               class="block text-cyan-600 hover:underline mb-2">
                📄 Affiliation Certificate
            </a>
        @endif

        @if($college->accreditation_certificate)
            <a href="{{ asset('public/'.$college->accreditation_certificate) }}"
               target="_blank"
               class="block text-cyan-600 hover:underline">
                📄 Accreditation Certificate
            </a>
        @endif
    </div>

</div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let isEnabled = {{ $college->two_factor_enabled ? 'true' : 'false' }};
    
    document.getElementById('toggleWrapper').addEventListener('click', function(e) {
        e.preventDefault(); // Form submit rok do pehle
        
        const toggleBg = document.getElementById('toggleBg');
        const toggleCircle = document.getElementById('toggleCircle');
        const hiddenInput = document.getElementById('hiddenInput');
        const form = document.getElementById('twoFactorForm');
        
        isEnabled = !isEnabled;
        
        if (isEnabled) {
            toggleBg.style.backgroundColor = '#10b981'; // green-500
            toggleCircle.style.transform = 'translateX(20px)';
            hiddenInput.value = '1';
        } else {
            toggleBg.style.backgroundColor = '#d1d5db'; // gray-300
            toggleCircle.style.transform = 'translateX(0)';
            hiddenInput.value = '0';
        }
        
        // Proper animation dekhne ke liye 400ms wait
        setTimeout(() => {
            form.submit();
        }, 400);
    });
});
</script>
@endsection
