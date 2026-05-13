<div class="table-card">
    <div class="table-wrapper">
        <table class="data-table" id="search-table">
            <thead>
                <tr>
                    <th style="width: 60px;" class="text-center">SR NO.</th>
                    <th>CLIENT NAME</th>
                    <th>SERVICE NAME</th>
                    <th>DATE</th>
                    <th>TIME SLOT</th>
                    <th class="text-center">STATUS</th>
                    <th class="text-center" style="width: 150px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($bookings) && count($bookings) > 0)
                    @foreach($bookings as $booking)
                        @php
                            $status = $booking->status ?? 'pending';
                            $statusClass = match($status) {
                                'confirmed' => 'status-confirmed',
                                'rejected' => 'status-rejected',
                                'paid' => 'status-paid',
                                'completed' => 'status-completed',
                                default => 'status-pending',
                            };
                        @endphp
                        <tr>
                            <td class="text-center">
                                <span style="font-weight: 500; color: #6b7280;">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1f2937;">
                                    {{ $booking->customer->name ?? 'N/A' }}
                                </div>
                            </td>
                            <td>
                                <span style="color: #374151;">
                                    {{ $booking->service->service_name ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <span style="color: #6b7280;">
                                    {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('d M,Y') : 'N/A' }}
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
                            <td class="text-center">
                                @php
                                    $allowed = match ($status) {
                                        'pending'   => ['pending','confirmed','rejected'],
                                        'confirmed' => ['confirmed','rejected'],
                                        'paid'      => ['paid','completed'],
                                        'completed' => ['completed'],
                                        'rejected' => ['rejected', 'confirmed'],
                                        default     => [$status],
                                    };
                                @endphp

                                <select class="status-select booking-status" data-id="{{ $booking->id }}">
                                    @foreach ($allowed as $opt)
                                        <option value="{{ $opt }}" {{ $status == $opt ? 'selected' : '' }}>
                                            {{ ucfirst($opt) }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="text-center">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                    <a href="{{ route('therapist.booking.details', $booking->id) }}" 
                                       class="btn-action btn-view">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>
                                    
                                    @if(isset($booking->zoommetting) && $booking->zoommetting->start_url && $booking->status == 'paid')
                                        <a target="_blank" href="{{ $booking->zoommetting->start_url }}" 
                                           class="btn-action btn-zoom" title="Start Session">
                                            <svg fill="currentColor" viewBox="0 0 24 20">
                                                <path d="M4 5a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V9l3 2V7l-3 2V7a2 2 0 00-2-2H4z"/>
                                            </svg>
                                            Start
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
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
                @endif
            </tbody>
        </table>
    </div>
</div>