@extends('template.admin.layout')
@section('title', 'Students Used Subscription')
@section('main')
<main>

@if($errors->any())
    <div style="color: red;text-align: center;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('success'))
<div id="successid" 
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 3000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-500"
    x-transition:enter-start="opacity-0 translate-x-10"
    x-transition:enter-end="opacity-100 translate-x-0"
    x-transition:leave="transition ease-in duration-500"
    x-transition:leave-start="opacity-100 translate-x-0"
    x-transition:leave-end="opacity-0 translate-x-10"
    class="fixed top-6 right-6 z-50 bg-green-400 text-white px-5 py-3 rounded-lg shadow-lg flex items-center gap-2"
>
    <span class="font-semibold">
        {{ session('success') }}
    </span>
</div>
@endif

@if (session('error'))
    <div id="errorid" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1">
    <div class="mb-1 w-full">
        <div class="mb-4 mt-2 flex items-center justify-between">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="inline-flex items-center">
                    <li class="inline-flex items-center">
                        <a href="{{route('admin.dashboard')}}" class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">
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
                            <a href="{{ route('college.index') }}" class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 font-medium text-base">University</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <a href="{{ route('subscription.index', $college_id) }}" class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 font-medium text-base">Subscriptions</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="text-gray-400 ml-1 md:ml-2 font-medium text-base" aria-current="page">Used Students</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Filter Button (Right Side) -->
            <button onclick="openfilterModal()"
                class="relative bg-cyan-600 text-white px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-cyan-700 transition">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"></path>
                </svg>
                Filter
                <span id="filter_count" class="bg-white text-cyan-600 text-xs font-semibold px-2 py-0.5 rounded-full">
                    {{ request()->hasAny(['student_name', 'service_id', 'status', 'from_date', 'to_date']) ? 'Active' : '0' }}
                </span>
            </button>
        </div>

        <div class="block sm:flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-900">Subscription: 
                    <span class="text-blue-600">{{ $subscription->subscription_code }}</span>
                    <span class="ml-2 px-3 py-1 rounded-full text-xs font-semibold text-white {{ $subscription->status === 'Active' ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ ucfirst($subscription->status) }}
                    </span>
                </h2>
                <div class="flex flex-wrap gap-4 mt-1 text-sm text-gray-600">
                    <span>Price: ₹{{ $subscription->price }}</span>
                    <span>•</span>
                    <span>Period: {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }} to {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}</span>
                    <span>•</span>
                    <span>Max Students: {{ $subscription->max_students }}</span>
                </div>
            </div>

            <div class="flex items-center mt-3 sm:mt-0">
                <!-- Back Button -->
                <a href="{{ route('subscription.index', $college_id) }}" 
                   class="text-gray-700 bg-white border border-gray-300 hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm inline-flex items-center px-4 py-2.5 text-center">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M9.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 1.414L7.414 9H15a1 1 0 110 2H7.414l2.293 2.293a1 1 0 010 1.414z" clip-rule="evenodd"></path>
                    </svg>
                    Back to Subscriptions
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Filter Modal -->
<div id="filterModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md mx-4">
        <div class="bg-cyan-600 text-white px-6 py-4 rounded-t-lg flex justify-between items-center">
            <h3 class="text-lg font-semibold">Filter Students</h3>
            <button onclick="hideModal()" class="text-white hover:text-gray-200 text-2xl">&times;</button>
        </div>
        
        <form id="filterForm" method="GET" action="" class="p-6">
            @csrf
            <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
            
            <div class="space-y-4">
                <!-- Student Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
                    <input type="text" name="student_name" 
                           value="{{ request('student_name') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                </div>
                
                <!-- Service -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Service</label>
                    <select name="service_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                        <option value="">All Services</option>
                        @foreach($services ?? [] as $service)
                            <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                                {{ $service->service_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Status -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                
                <!-- Date Range -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                        <input type="date" name="from_date" 
                               value="{{ request('from_date') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                        <input type="date" name="to_date" 
                               value="{{ request('to_date') }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" onclick="clearFilters()" 
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Clear
                </button>
                <button type="button" onclick="hideModal()" 
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700">
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="p-4">
    @if(!$usedStudents->isEmpty())
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <!-- Total Students Card -->
        <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Students Used</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $usedStudents->count() }}</p>
                </div>
            </div>
        </div>
        
        <!-- Remaining Students Card -->
        <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Remaining Students</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ ($subscription->max_students ?? 0) - $usedStudents->count() }}
                        <span class="text-sm font-normal text-gray-500">
                            / {{ $subscription->max_students ?? 0 }} total
                        </span>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Latest Usage Card -->
        <div class="bg-white rounded-lg shadow p-4 border border-gray-200">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Latest Usage</p>
                    <p class="text-lg font-semibold text-gray-900">
                        @php
                            $latest = $usedStudents->sortByDesc('updated_at')->first();
                        @endphp
                        {{ $latest ? \Carbon\Carbon::parse($latest->updated_at)->format('d M Y') : 'N/A' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    <!-- Table Section -->
    <div class="overflow-x-auto shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 table-fixed">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">SR. NO.</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Student</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Service</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Meeting Date</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Used At</th>
                    <th class="p-3 text-center text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($usedStudents as $student)
                <tr class="hover:bg-gray-50">
                    <td class="p-3 text-center">{{ $loop->iteration }}</td>
                    <td class="p-3 text-center">
                        <div class="font-medium text-gray-900">{{ $student->customer->name ?? 'N/A' }}</div>
                        <div class="text-sm text-gray-500">{{ $student->customer->email ?? '' }}</div>
                    </td>
                    <td class="p-3 text-center">{{ $student->service->service_name ?? 'N/A' }}</td>
                    <td class="p-3 text-center">
                        @if(isset($student->meeting_date))
                            {{ \Carbon\Carbon::parse($student->meeting_date)->format('d M Y') }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($student->status === 'confirmed') bg-green-100 text-green-800
                            @elseif($student->status === 'paid') bg-blue-100 text-blue-800
                            @elseif($student->status === 'rejected') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800
                            @endif">
                            {{ ucfirst($student->status ?? 'N/A') }}
                        </span>
                    </td>
                    <td class="p-3 text-center">
                        {{ isset($student->updated_at) ? \Carbon\Carbon::parse($student->updated_at)->format('d M Y h:i A') : 'N/A' }}
                    </td>
                    <td class="p-3 text-center">
                        <a href="{{ route('admin.subscription.details', $student->id) }}" 
                           class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path>
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path>
                            </svg>
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 0c-.76 0-1.5-.19-2.17-.54a9.914 9.914 0 00-5.33 0c-.67.35-1.41.54-2.17.54"></path>
                            </svg>
                            <p class="text-lg font-medium text-gray-400">No students have used this subscription yet</p>
                            <p class="text-sm text-gray-500 mt-1">Students will appear here when they use the subscription</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</main>
<script>
// Filter Modal Functions
function openfilterModal() {
    document.getElementById('filterModal').classList.remove('hidden');
}

function hideModal() {
    document.getElementById('filterModal').classList.add('hidden');
}

function clearFilters() {
    // Clear all form inputs
    document.getElementById('filterForm').reset();
    
    // Reset URL without filter parameters
    const url = new URL(window.location.href);
    url.search = '';
    window.location.href = url.toString();
}

// Update filter count
function updateFilterCount() {
    const params = new URLSearchParams(window.location.search);
    let activeFilters = 0;
    
    if (params.has('student_name') && params.get('student_name') !== '') activeFilters++;
    if (params.has('service_id') && params.get('service_id') !== '') activeFilters++;
    if (params.has('status') && params.get('status') !== '') activeFilters++;
    if (params.has('from_date') && params.get('from_date') !== '') activeFilters++;
    if (params.has('to_date') && params.get('to_date') !== '') activeFilters++;
    
    document.getElementById('filter_count').textContent = activeFilters;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateFilterCount();
    
    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideModal();
    });
    
    // Close modal when clicking outside
    document.getElementById('filterModal').addEventListener('click', function(e) {
        if (e.target.id === 'filterModal') hideModal();
    });
    
    // Auto-hide success/error messages
    setTimeout(function() {
        const el = document.getElementById('successid');
        const el2 = document.getElementById('errorid');
        if (el) el.style.display = 'none';
        if (el2) el2.style.display = 'none';
    }, 10000);
});
</script>

@endsection