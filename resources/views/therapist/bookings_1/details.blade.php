@extends('therapist.template.layout')

@section('main')
<div id="main-content" class="h-full w-full bg-gray-50 relative overflow-y-auto lg:ml-64">
    <main>

        {{-- 🔹 Breadcrumb + Header Section --}}
        <div class="p-4 pb-0 bg-white block sm:flex items-center justify-between border-b border-gray-200 lg:mt-1.5">
            <div class="mb-1 w-full">
                <div class="mb-4 mt-2 flex items-center justify-between px-2 grid grid-cols-2">
                    {{-- Breadcrumb --}}
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center">
                            <li class="inline-flex items-center">
                                <a href="{{ route('therapist.dashboard') }}"
                                   class="text-gray-700 hover:text-gray-900 inline-flex items-center text-base">
                                    <svg class="w-5 h-5 mr-2.5" fill="currentColor" viewBox="0 0 20 20"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z">
                                        </path>
                                    </svg>
                                    Home
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                    <a href="#"
                                       class="text-gray-700 hover:text-gray-900 ml-1 md:ml-2 text-sm font-medium text-base">
                                        Bookings
                                    </a>
                                </div>
                            </li>
                            <!-- <li>
                                <div class="flex items-center">
                                    <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                    <span class="text-gray-400 ml-1 md:ml-2 text-sm font-medium" aria-current="page">
                                        List
                                    </span>
                                </div>
                            </li> -->
                        </ol>
                    </nav>

                    {{-- Page Title --}}
                    <div class="text-end">
                        <div class="items-center space-x-2 sm:space-x-3 ml-auto mx-0" style="margin-right: 0px;">
                            <span class="  text-gray-700 hover:text-gray-900 inline-flex items-center text-base" style="margin-left: 0px;">Details</span>
                        </div>
                    </div>
                </div>

                {{-- Flash Messages --}}
                @if ($errors->any())
                    <div style="color: red; text-align: center;">
                        <ul>
                            @foreach ($errors->all() as $error)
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
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- 🔹 Form Section --}}
      
    <main class="p-4 pt-0">
      
<div class="bg-white shadow-lg rounded-xl p-8 md:p-14 max-w-6xl mx-auto mt-5">

    <!-- Title -->
    <h2 class="text-xl font-bold text-gray-800 mb-10 head-title">Booking Details</h2>

    <!-- 2 Column Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-20">

        <!-- LEFT SIDE -->
        <div class="space-y-6">

            <div>
                <p class="text-gray-500 text-sm font-medium">Client Name</p>
                <p class="text-gray-800 text-xs ">{{ $booking->customer->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm font-medium">Therapist</p>
                <p class="text-gray-800 text-xs">{{ $booking->therapistDetails->first_name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm font-medium">Date</p>
                <p class="text-gray-800 text-xs">
                    {{ \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm font-medium">Status</p>

                <span class="px-1 py-1 rounded-full text-xs font-semibold 
                    {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-700' :
                       ($booking->status == 'rejected' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst($booking->status) }}
                </span>
            </div>
			     
			
			
            @if($booking->notes)
            <div>
                <p class="text-gray-500 text-sm font-medium">Notes</p>
                <p class="text-gray-800 text-xs">{{ $booking->notes }}</p>
            </div>
            @endif
			
			


        </div>

        <!-- RIGHT SIDE -->
        <div class="space-y-6">

            <div>
                <p class="text-gray-500 text-sm font-medium">Service Name</p>
                <p class="text-gray-800 text-xs">{{ $booking->service->service_name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm font-medium">Customer Name</p>
                <p class="text-gray-800 text-xs">{{ $booking->customer->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm font-medium">Time Slot</p>
                <p class="text-gray-800 text-xs ">{{ $booking->meeting_slot ?? 'N/A' }}</p>
            </div>
			
						<?php if(!empty($booking->price) && $booking->price > 0): ?>
						<div>
    <strong>Final Price:</strong>

    <?php 
        $original = $booking->price;
        $discount = $booking->discount_percentage;
        $discounted = ($original && $discount) 
                        ? ($original - ($original * $discount / 100)) 
                        : null;
    ?>

    <?php if ($discount && $discount > 0): ?>
	
	  <span style="color:green; font-weight:bold; margin-left:8px;">
            <?php echo number_format($discounted, 2); ?> <?=$booking->currency??'INR'?>
        </span>
		
        <span style="text-decoration: line-through; color:red; margin-left:8px;">
            <?php echo $original; ?> <?=$booking->currency??'INR'?>
        </span>

        <span style="color:blue; margin-left:8px;">
            (<?php echo $discount; ?>% Off)
        </span>
    <?php else: ?>
        <span style="color:green; font-weight:bold;">
            <?php echo $original; ?> <?=$booking->currency??'INR'?>
        </span>
    <?php endif; ?>
</div>
      <?php endif; ?>     
			
			

            @if($booking->coupon_id)
            <div>
                <p class="text-gray-500 text-sm font-medium">Coupon Used</p>
                <p class="text-gray-800 ">{{ $booking->coupon_id }}</p>
            </div>
            @endif

            @if(isset($booking->zoommetting))
            <div>
                <p class="text-gray-500 text-sm font-medium">Meeting Link</p>
                <a target="_blank" href="{{ $booking->zoommetting->start_url }}"
                   class="text-blue-600 font-semibold hover:underline">
                    Click To Start The Meeting
                </a>
            </div>
            @endif
			
{{-- Customer Review --}}
<div class="mt-6">
    <p class="text-gray-500 text-sm font-medium">Service Review</p>

    <div class="">
        @if($booking->review)

            {{-- Stars --}}
            <div class="flex items-center mb-2">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-5 h-5 {{ $i <= $booking->review->rating ? 'text-yellow-400' : 'text-gray-300' }}"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.38 2.455a1 1 0 00-.364 1.118l1.287 3.961c.3.922-.755 1.688-1.54 1.118l-3.38-2.454a1 1 0 00-1.175 0l-3.38 2.454c-.784.57-1.838-.196-1.539-1.118l1.286-3.961a1 1 0 00-.364-1.118L2.049 9.387c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.287-3.96z"/>
                    </svg>
                @endfor
            </div>

            {{-- Comment --}}
            <p class="text-gray-700 text-sm">
                {{ $booking->review->comment ?: 'No comments provided' }}
            </p>   
			<p class="text-gray-700 text-sm">
                        {{ \Carbon\Carbon::parse($booking->review->created_at)->format('d M Y, h:i A') }}

            </p>

        @else
            {{-- No Review Yet --}}
            <p class="text-gray-800 text-xs">
                ⭐ Rating not given yet
            </p>
        @endif
    </div>
</div>


        </div>
		
		
    </div>
</div>

<!-- Back Button -->
<div class="mt-6 text-right">
    <a href="{{ url()->previous() }}"
       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded-full shadow-md transition">
       ← Back
    </a>
</div>
 	<script>
	document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const el = document.getElementById('successid');
        const el2 = document.getElementById('errorid');
        if (el) {
            el.style.display = 'none';
        }
        if (el2) {
            el2.style.display = 'none';
        }
    }, 10000); // 10000 milliseconds = 10 seconds
});

</script>
    </main>

@endsection