<div class="table-card">
    <div class="table-wrapper">
        <table class="data-table" id="search-table">
            <thead>
                <tr>
                    <th style="width: 60px;" class="text-center">SR NO.</th>
                    <th>THERAPIST NAME</th>
                    <th>SERVICE NAME</th>
                    <th>APPOINTMENT DATE</th>
                    <th>TIME SLOT</th>
                    <th class="text-center">STATUS</th>
                    <th class="text-center" style="width: 120px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td class="text-center">
                        <span style="font-weight: 500; color: #6b7280;">{{ $loop->iteration }}</span>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: #1f2937;" title="{{ $booking->customer->name ?? 'No description' }}">
                            {{ $booking->therapistDetails->first_name ?? 'N/A'}} {{ $booking->therapistDetails->middle_name ?? 'N/A'}} {{ $booking->therapistDetails->last_name ?? 'N/A'}}
                        </div>
                    </td>
                    <td>
                        <span style="color: #374151;">
                            {{ $booking->service->service_name ?? 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span style="color: #6b7280;">
                            {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d,Y') : 'N/A' }}
                        </span>
                    </td>
                    <td>
                        <span style="color: #374151; font-weight: 500;">
                            {{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
                        </span>
                    </td>
                    <td class="text-center" >
                        @php
                            $status = $booking->status ?? 'pending';
                            $statusClass = match($status) {
                                'confirmed' => 'status-confirmed',
                                'rejected' => 'status-rejected',
                                'paid' => 'status-paid',
                                'completed' => 'status-completed',
                                default => 'status-pending',
                            };
                            $statusLabel = ucfirst($status);
                            $zoomMeeting = $booking->zoommetting ?? $booking->zoomMeeting ?? $booking->zoom_meeting ?? null;
                        @endphp
                        
                        <span class="status-badge {{ $statusClass }}">
                            <span class="status-dot"></span>
                            {{ $statusLabel }}
                        </span>
                        
                        <div class="meeting-section" style="margin-top: 0.5rem;">
                            @if($status == 'confirmed')
                                <a href="{{ route('razorpay.payment', ['code' => encryptId($booking->id)]) }}" 
                                   class="btn-pay-now">
                                    <svg fill="currentColor" viewBox="0 0 20 20" style="width: 14px; height: 14px;">
                                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"/>
                                        <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"/>
                                    </svg>
                                    Pay Now
                                </a>
                            @endif
                            
                            @if($status == 'paid')
                                <div id="meeting-section-{{ $booking->id }}">
                                    @if($zoomMeeting && $zoomMeeting->join_url)
                                        <a target="_blank" href="{{ $zoomMeeting->join_url }}" class="btn-join-meeting">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            Join Now
                                        </a>
                                    @else
                                        <button onclick="setupAndJoinMeeting({{ $booking->id }})" class="btn-setup-meeting">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            Setup Meeting
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('cook.booking.details', $booking->id) }}" class="btn-action btn-indigo">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="no-data-state">
                            <svg class="no-data-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <h3 class="no-data-title">No bookings found</h3>
                            <p class="no-data-subtitle">Your bookings will appear here</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>
<script>
$(document).on('change', '.booking-status', function () {
    let bookingId = $(this).data('id');
    let status = $(this).val();
    let select = $(this);

    Swal.fire({
        title: 'Are you sure?',
        text: "Change booking status to '" + status + "'?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#06b6d4',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Yes, change it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "{{ route('booking.update.status') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id: bookingId,
                    status: status
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Status Updated!',
                            text: 'Booking status changed to ' + status + '.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to update booking status.',
                        });
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong while updating status.',
                    });
                }
            });
        } else {
            select.val(select.data('old') || "{{ $booking->status ?? '' }}");
        }
    });
});

$(document).on('focus', '.booking-status', function () {
    $(this).data('old', $(this).val());
});

function createMeetingNow(bookingId) {
    Swal.fire({
        title: 'Create Meeting Link?',
        text: 'Generate Zoom meeting link for this session.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#06b6d4', 
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Yes, create it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: "/booking/create-meeting",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    booking_id: bookingId
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Meeting link created successfully.',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message,
                        });
                    }
                }
            });
        }
    });
}

function setupAndJoinMeeting(bookingId) {
    Swal.fire({
        title: 'Creating Meeting...',
        text: 'Please wait while we setup your Zoom meeting.',
        icon: 'info',
        showCancelButton: false,
        showConfirmButton: false,
        allowOutsideClick: false
    });
    
    $.ajax({
        url: "/booking/create-meeting",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            booking_id: bookingId
        },
        success: function (response) {
            if (response.success && response.join_url) {
                Swal.close();
                window.open(response.join_url, '_blank');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Meeting Created!',
                    text: 'Zoom meeting has been created. Opening now...',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
                
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: response.message || 'Failed to create meeting.',
                });
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong. Please try again.',
            });
        }
    });
}
</script>