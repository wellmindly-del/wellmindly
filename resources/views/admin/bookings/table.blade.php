<div class="table-card">
    <div class="table-wrapper">
        <table class="booking-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th>CLIENT NAME</th>
                    <th>COUNSELLOR NAME</th>
                    <th>SERVICE NAME</th>
                    <th>APPOINMENT DATE</th>
                    <th>TIME SLOT</th>
                    <th>STATUS</th>
                    <th class="text-center" style="width: 120px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($bookings) && count($bookings) > 0)
                    @foreach($bookings as $booking)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            @if($booking->customer)
                                <a href="{{ route('admin.customerform', $booking->customer->id) }}" 
                                   class="client-link"
                                   title="{{ $booking->customer->name ?? 'No Name' }}">
                                    {{ \Illuminate\Support\Str::limit($booking->userDetails->full_name ?? 'N/A', 20, '...') }}
                                </a>
                            @else
                                <span class="text-gray-400">User Removed</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.theraphistform', $booking->therapist->id) }}" 
                               class="therapist-link"
                               title="{{ $booking->therapistDetails->full_name ?? '-' }}">
                                {{ \Illuminate\Support\Str::limit($booking->therapistDetails->full_name ?? '-', 20, '...') }}
                            </a>
                        </td>
                        <td>
                            <span class="cell-text">{{ $booking->service->service_name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text">
                                {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') : 'N/A' }}
                            </span>
                        </td>
                        <td>
                         <!--   <span class="cell-text">{{ $booking->meeting_slot ?? 'N/A' }}</span>-->
						 <span class="cell-text">
							{{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
						</span>
                        </td>
                        <td>
                            <!-- <select name="status" 
                                    id="status-{{ $booking->id }}" 
                                    class="status-select booking-status"
                                    data-id="{{ $booking->id }}">
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select> -->
                            @php
                                $status = strtolower($booking->status);

                                $statusClasses = [
                                    'pending'   => 'bg-yellow',
                                    'confirmed' => 'bg-green',
                                    'rejected'  => 'bg-red', 
                                    'paid'      => 'bg-blue',
                                ];

                                $badgeClass = $statusClasses[$status] ?? 'bg-gray';
                            @endphp

                            <span class="badge status-badge {{ $badgeClass }} capitalize">
                                {{ $status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.bookings.details', $booking->id) }}" class="btn-view">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <h3 class="no-data-title">No bookings found</h3>
                                <p class="no-data-subtitle">Try adjusting your filters</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<script>
function reinitializeTable() {
    if ($.fn.DataTable && $('#search-table').length) {
        if ($.fn.DataTable.isDataTable('#search-table')) {
            $('#search-table').DataTable().destroy();
        }
        $('#search-table').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            language: {
                search: "Search bookings:",
                lengthMenu: "Show _MENU_ bookings per page",
                info: "Showing _START_ to _END_ of _TOTAL_ bookings",
                infoEmpty: "No bookings available",
                zeroRecords: "No matching bookings found"
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function() {
    reinitializeTable();
});
</script>