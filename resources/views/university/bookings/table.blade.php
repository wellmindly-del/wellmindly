<table class="data-table" id="search-table">
    <thead>
        <tr>
            <th class="text-center">SR. NO.</th>
            <th>Student Name</th>
            <th>Counsellor Name</th>
            <th>Service Name</th>
            <th class="text-center">Date</th>
            <th class="text-center">Time Slot</th>
            <th class="text-center">Status</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($bookings) && count($bookings) > 0)
            @foreach($bookings as $booking)
                @php
                    $status = $booking->status ?? 'pending';
                    $statusConfig = [
                        'pending' => ['class' => 'badge-warning', 'label' => 'Pending'],
                        'confirmed' => ['class' => 'badge-info', 'label' => 'Confirmed'],
                        'paid' => ['class' => 'badge-primary', 'label' => 'Paid'],
                        'rejected' => ['class' => 'badge-danger', 'label' => 'Rejected'],
                        'completed' => ['class' => 'badge-success', 'label' => 'Completed'],
                    ];
                    $currentStatus = $statusConfig[$status] ?? ['class' => 'badge-secondary', 'label' => ucfirst($status)];
                    $zoomMeeting = $booking->zoommetting ?? $booking->zoomMeeting ?? $booking->zoom_meeting ?? null;
                @endphp
                <tr>
                    {{-- SR. NO. --}}
                    <td class="text-center">{{ $loop->iteration }}</td>

                    {{-- Student Name --}}
                    <td>
                        @if($booking->customer)
                            <a href="{{ route('admin.customerform', $booking->customer->id) }}" class="table-link">
                                <div class="user-info">
								{{--  <div class="user-avatar">
                                        {{ strtoupper(substr($booking->customer->name ?? 'U', 0, 1)) }}
								</div> --}}
                                    <span class="user-name">{{ \Illuminate\Support\Str::title($booking->customer->name ?? 'N/A') }}</span>
                                </div>
                            </a>
                        @else
                            <span class="text-muted">User Removed</span>
                        @endif
                    </td>

                    {{-- Therapist Name --}}
                    <td>
                        @if($booking->therapist)
                            <a href="{{ route('admin.theraphistform', $booking->therapist->id) }}" class="table-link">
                                <div class="user-info">
								{{-- <div class="user-avatar therapist">
                                        {{ strtoupper(substr($booking->therapistDetails->full_name ?? 'T', 0, 1)) }}
								</div> --}}
                                    <span class="user-name">{{ \Illuminate\Support\Str::title($booking->therapistDetails->full_name ?? '-') }}</span>
                                </div>
                            </a>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>

                    {{-- Service Name --}}
                    <td>
                        <span class="service-name">{{ $booking->service->service_name ?? 'N/A' }}</span>
                    </td>

                    {{-- Date --}}
                    <td class="text-center">
                        <!-- <div class="date-badge">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') : 'N/A' }}
                        </div> -->
                            {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') : 'N/A' }}
                    </td>

                    {{-- Time --}}
                    <td class="text-center">
                        <div class="time-badge">
                            <!-- <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg> -->
                             {{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
                        </div>
                    </td>

                    {{-- Status --}}
                    <td class="text-center">
                        <span class="badge {{ $currentStatus['class'] }}">
                            {{ $currentStatus['label'] }}
                        </span>
                        
                        {{-- Action Buttons based on Status --}}
                        <div class="status-actions">
                            @if($status == 'confirmed')
                                <a href="{{ route('razorpay.payment', ['code' => encryptId($booking->id)]) }}" 
                                   class="btn btn-sm btn-pay">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                    Pay Now
                                </a>
                            @endif
                            
                            @if($status == 'paid')
                                <div id="meeting-section-{{ $booking->id }}">
                                    @if($zoomMeeting && $zoomMeeting->join_url)
                                        <a target="_blank" href="{{ $zoomMeeting->join_url }}" class="btn btn-sm btn-join">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            Join Now
                                        </a>
                                    @else
                                        <button onclick="setupAndJoinMeeting({{ $booking->id }})" class="btn btn-sm btn-primary">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            Setup Meeting
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </td>

                    {{-- Actions --}}
                    <td class="text-center">
                        <div class="action-btn-group">
                            {{-- View Button --}}
                            <a href="{{ route('university.bookings.details', $booking->id) }}" 
                               class="btn-action btn-view" 
                               title="View Booking">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="8">
                    <div class="no-data">
                        <div class="no-data-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h3 class="no-data-title">No bookings found</h3>
                        <p class="no-data-subtitle">There are no bookings matching your criteria</p>
                    </div>
                </td>
            </tr>
        @endif
    </tbody>
</table>