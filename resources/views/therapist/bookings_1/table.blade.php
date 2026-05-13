
<div class="flex flex-col">
    <div class="overflow-x-auto">
        <div class="align-middle inline-block min-w-full">
            <div class="shadow overflow-hidden">
                <table class="table-fixed min-w-full divide-y divide-gray-200" id="search-table">
                    <thead class="bg-gray-100">
                        <tr>
                            <!--<th scope="col" class="p-2">
                                <div class="flex items-center">
                                    <input id="checkbox-all" aria-describedby="checkbox-1" type="checkbox"
                                        class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                                    <label for="checkbox-all" class="sr-only">checkbox</label>
                                </div>
                            </th>-->
							
								 <th scope="col" class="p-2 text-center text-xs font-medium text-gray-500 uppercase">
                                SR. NO. 
                            </th>
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Client Name
                            </th>
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Service Name
                            </th>
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Date
                            </th>
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Time
                            </th>
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Status
                            </th>
                            <!-- <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Action
                            </th> -->
                            <th scope="col"
                                class="p-2 text-left text-xs font-medium text-gray-500 uppercase text-center">
                                Action
                            </th>

                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(isset($bookings) && count($bookings) > 0)
                        @foreach($bookings as $booking)
                        <tr class="hover:bg-gray-100">
                          <!--  <td class="p-2 w-4 text-center">
                                <div class="flex items-center">
                                    <input id="checkbox-1" aria-describedby="checkbox-1" type="checkbox"
                                        class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                                    <label for="checkbox-1" class="sr-only">checkbox</label>
                                </div>
                            </td>-->
							
												<td class="p-2 whitespace-nowrap text-center text-base text-gray-900">
                                                         {{ $loop->iteration }}
                                                  </td>
                            <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
                                <div class="text-base   text-gray-900"
                                    title="{{ Str::limit($booking->customer->name ?? 'No description', 50) }}">
                                    {{ $booking->customer->name ?? 'N/A' }}</div>
                            </td>
                            <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
                                {{ $booking->service->service_name ?? 'N/A' }}</td>
                            <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
                                {{ $booking->meeting_date ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') : 'N/A' }}
                            </td>
                            <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
                                {{ $booking->meeting_slot ?? 'N/A' }}</td>
                            <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
                                <select name="status" id="status-{{ $booking->id }}" class="form-select booking-status"
                                    data-id="{{ $booking->id }}">
                                    <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed</option>
                                    <option value="rejected" {{ $booking->status == 'rejected' ? 'selected' : '' }}>
                                        Rejected</option>
                                    <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>
                                    Paid</option> 
									<option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>
                                    Completed</option>
                                </select>
                            </td>


      <!--  <td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">

    {{-- View Button (Always Visible) --}}
    <a href="{{ route('booking.details', $booking->id) }}" 
       class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
        </svg>
        View
    </a>

    @if(isset($booking->zoommetting))
        <button type="button" class="px-2 border rounded-xl hover:bg-gray-50 transition-colors duration-200">
            <a target="_blank" href="{{ $booking->zoommetting->start_url }}" title="Start Session" class="mt-2 "><svg class="-ml-1 h-8 text-blue-500" fill="currentColor" viewBox="0 0 24 20">
  <path d="M4 5a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V9l3 2V7l-3 2V7a2 2 0 00-2-2H4z"/>
</svg></a>
        </button>
    @endif

  
</td>-->

<td class="p-2 whitespace-nowrap text-base text-gray-900 text-center">
    <div class="flex items-center justify-center gap-2">
        {{-- View Button --}}
        <a href="{{ route('booking.details', $booking->id) }}" 
           class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            View
        </a>

        {{-- Zoom Button --}}
        @if(isset($booking->zoommetting))
            <a target="_blank" href="{{ $booking->zoommetting->start_url }}" 
               title="Start Session"
               class="inline-flex items-center px-2 py-2 border rounded-xl hover:bg-gray-50 transition-colors duration-200">
                <svg class="h-6 w-6 text-blue-500" fill="currentColor" viewBox="0 0 24 20">
                    <path d="M4 5a2 2 0 00-2 2v6a2 2 0 002 2h8a2 2 0 002-2V9l3 2V7l-3 2V7a2 2 0 00-2-2H4z"/>
                </svg>
            </a>
        @endif
    </div>
</td>


                            <td class="p-2 whitespace-nowrap text-base font-normal text-gray-900 text-center">
                                
                            
                            <!-- Trigger Button
                                <button type="button"
                                    class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                                    onclick="openModal('{{ $booking->id }}')" aria-controls="modal-{{ $booking->id }}"
                                    aria-expanded="false">
                                    Eye icon 
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    Details
                                </button> -->



                                <!-- Modal (initial hidden) -->
                                <div id="modal-{{ $booking->id }}"
                                    class="modal-root hidden fixed inset-0 z-50 flex items-center justify-center">
                                    <!-- Backdrop -->
                                    <div class="modal-backdrop fixed inset-0 bg-black/40 transition-opacity"
                                        onclick="closeModal('{{ $booking->id }}')"></div>

                                    <!-- Modal panel -->
                                    <div role="dialog" aria-modal="true"
                                        aria-labelledby="modal-title-{{ $booking->id }}"
                                        class="modal-panel relative w-full max-w-lg mx-4 transform transition-all duration-300 scale-95 opacity-0"
                                        id="modal-panel-{{ $booking->id }}"
                                        onkeydown="modalKeyHandler(event, '{{ $booking->id }}')">

                                        <!-- Card -->
                                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                                            <!-- Header -->
                                            <div
                                                class="relative bg-gradient-to-r from-blue-500 to-purple-600 rounded-t-2xl p-6 text-white">
                                                <div class="flex justify-between items-start">
                                                    <div class="flex justify-between items-start">
                                                        <h3 id="modal-title-{{ $booking->id }}"
                                                            class="text-xl font-bold">Booking Details</h3>
                                                        <p class="text-blue-100 text-sm mt-1 ml-3">#{{ $booking->id }}</p>
                                                    </div>
                                                    <button type="button" aria-label="Close modal"
                                                        class="text-white/90 hover:text-white transition-colors duration-200 p-1 rounded-full hover:bg-white/10"
                                                        onclick="closeModal('{{ $booking->id }}')">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Content -->
                                            <div class="p-6 space-y-6">
                                                <!-- Service -->
                                                <div class="space-y-2 text-sm">
                                                <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Service Name:</h4>
                                                    <p class="text-blue-700">{{ $booking->service->service_name ?? 'N/A' }}</p>
                                                </div>

                                                <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Service Detail:</h4>
                                                    <p class="text-blue-700">{{ $booking->service->service_details ?? 'N/A' }}</p>
                                                </div>

                                                <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Therapist Name:</h4>
                                                    <p class="text-blue-700">{{ $booking->therapistDetails->first_name ?? 'N/A' }}</p>
                                                </div>

                                                <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Customer Name:</h4>
                                                    <p class="text-blue-700">{{ $booking->customer->name ?? 'N/A' }}</p>
                                                </div>


                                            @php
                                                // don't use "use" inside this block; reference Carbon with fully-qualified name
                                                $meetingSlot = $booking->meeting_slot ?? '';
                                                $durationText = 'N/A';
                                                $displaySlot = $meetingSlot ?: 'N/A';

                                                // Find all times like "8:45 AM" in the string
                                                preg_match_all('/\d{1,2}:\d{2}\s?[APMapm]{2}/', $meetingSlot, $matches);

                                                if (!empty($matches[0]) && count($matches[0]) >= 2) {
                                                    // take the first matched time as start, last matched time as end
                                                    $firstTime = $matches[0][0];
                                                    $lastTime = $matches[0][count($matches[0]) - 1];

                                                    $start = \Carbon\Carbon::parse($firstTime);
                                                    $end = \Carbon\Carbon::parse($lastTime);

                                                    // if end is earlier than start (crosses midnight), add 1 day to end
                                                    if ($end->lessThan($start)) {
                                                        $end = $end->addDay();
                                                    }

                                                    $durationMinutes = $end->diffInMinutes($start);
                                                    $durationText = $durationMinutes . ' minutes';
                                                }
                                            @endphp

                                                 <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Date :</h4>
                                                    <p class="text-blue-700"> {{ \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') }}</p>
                                                </div>
                                                    <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Time Slot :</h4>
                                                    <p class="text-blue-700">  {{ $displaySlot }}</p>
                                                </div>
                                                     <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Duration :</h4>
                                                    <p class="text-blue-700">{{ $durationText }}</p>
                                                </div>
                                                  <!-- Notes -->
                                                @if($booking->notes)
                                                       <div class="flex justify-between items-center">
                                                    <h4 class="font-semibold text-blue-900">Additional Notes:</h4>
                                                    <p class="text-blue-700">{{ $booking->notes }}</p>
                                                </div>
                                                 @endif
                                            </div>                                          

                                                <!-- Status -->
                                                <div class="flex justify-center">
                                                    <span
                                                        class="px-6 py-3 rounded-full text-sm font-semibold shadow-sm
                            {{ $booking->status == 'confirmed' ? 'bg-green-100 text-green-700 border border-green-200' : ($booking->status == 'rejected' ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-yellow-100 text-yellow-700 border border-yellow-200') }}">
                                                        <span class="flex items-center space-x-2">
                                                            @if($booking->status == 'confirmed')
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            @elseif($booking->status == 'rejected')
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            @else
                                                            <svg class="w-4 h-4" fill="currentColor"
                                                                viewBox="0 0 20 20">
                                                                <path fill-rule="evenodd"
                                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            @endif
                                                            <span>{{ ucfirst($booking->status) }}</span>
                                                        </span>
                                                    </span>
                                                </div>

                                          
                                            </div>

                                            <!-- Footer -->
                                            <div class="border-t border-gray-100 px-6 py-4 bg-gray-50 rounded-b-2xl">
                                                <div class="flex justify-end space-x-3">
                                                    <button type="button" onclick="closeModal('{{ $booking->id }}')"
                                                        class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200 font-medium text-sm">
                                                        Close
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>


                        </tr>
                        @endforeach
                        @else
                        <tr>
                            <td colspan="6" class="p-2 text-center text-gray-500">No Bookings found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="{{asset('public/assets/js/sweetalert2@11.js')}}"></script>

<script>
$(document).on('focus', '.booking-status', function() {
    // Store old value before changing dropdown
    $(this).data('old', $(this).val());
});

$(document).on('change', '.booking-status', function() {
    let bookingId = $(this).data('id');
    let status = $(this).val();
    let select = $(this);

    // ✅ Simple confirm popup
    Swal.fire({
        title: 'Confirm?',
        text: "Change booking status to '" + status + "'?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes'
    }).then((result) => {
        if (result.isConfirmed) {
            updateStatus(bookingId, status, '', select);
        } else {
            // revert dropdown if canceled
            select.val(select.data('old'));
        }
    });
});

function updateStatus(bookingId, status, subscriptionCode, selectElement) {
    $.ajax({
        url: "{{ route('booking.update.status') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: bookingId,
            status: status,
            subscription_code: subscriptionCode 
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Update dropdown value
                $('#status-' + bookingId).val(response.status);

                // Refresh page after short delay
                setTimeout(() => {
                    window.location.reload();
                }, 1500);

            } else {
                Swal.fire('Error!', response.message || 'Update failed', 'error');
                selectElement.val(selectElement.data('old'));
            }
        },
        error: function(xhr) {
            Swal.fire('Error!', 'Server error occurred', 'error');
            selectElement.val(selectElement.data('old'));
        }
    });
}
</script>

<script>
// Ensure these functions are loaded once per page (place in a common JS file)
function openModal(id) {
    const root = document.getElementById('modal-' + id);
    const panel = document.getElementById('modal-panel-' + id);

    if (!root || !panel) return;

    // show root
    root.classList.remove('hidden');
    // allow transition on next frame
    requestAnimationFrame(() => {
        root.classList.add('show');
        panel.classList.add('show');
    });

    // set focus on panel (accessibility)
    panel.setAttribute('tabindex', '-1');
    panel.focus();

    // trap escape key
    document.addEventListener('keydown', function escHandler(e) {
        if (e.key === 'Escape') {
            closeModal(id);
            document.removeEventListener('keydown', escHandler);
        }
    }, {
        once: true
    });
}

function closeModal(id) {
    const root = document.getElementById('modal-' + id);
    const panel = document.getElementById('modal-panel-' + id);

    if (!root || !panel) return;

    // start hide animation
    panel.classList.remove('show');
    root.classList.remove('show');

    // wait for animation to finish then hide
    setTimeout(() => {
        root.classList.add('hidden');
    }, 220); // should match transition duration
}

// click outside handler: dragging clicks are already handled by backdrop onclick above
// editBooking stub (replace with real logic)
function editBooking(id) {
    // e.g. redirect to edit page
    window.location.href = '/bookings/' + id + '/edit';
}

// Optional: prevent body scroll when modal open
(function() {
    const observer = new MutationObserver(() => {
        const anyOpen = !!document.querySelector('.modal-root:not(.hidden)');
        document.body.style.overflow = anyOpen ? 'hidden' : '';
    });
    observer.observe(document.body, {
        attributes: false,
        childList: true,
        subtree: true
    });
})();

</script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tableEl = document.querySelector("#search-table");
    if(tableEl){
        new simpleDatatables.DataTable(tableEl);
    }
});
</script>
