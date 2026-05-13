{{-- views/admin/therapy/table.blade.php --}}
<div class="table-card">
    <div class="table-wrapper">
        <table class="therapist-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <!--<th class="text-center" style="width: 60px;">DP</th>-->
                    <th>NAME</th>
                    <th>SPECIALIZATION</th>
                    <th>REGISTRATION NO.</th>
                    <th>QUALIFICATION</th>
                    <th style="width: 120px;">STATUS</th>
					 <th class="text-center" style="width: 120px;">AVAILABLE BALANCE</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
			  @if(isset($therapylist) && count($therapylist) > 0)
                    @foreach($therapylist as $therpist)
				
				{{--  @php
    $therapistId = $therpist->user_id ?? null;

    $totalEarnings = \App\Models\TherapistEarning::where('therapist_id', $therapistId)
                    ->where('payment_type', 'credit')
                    ->sum('therapist_fee');

    $totalWithdrawn = \App\Models\WithdrawalRequest::where('therapist_id', $therapistId)
                    ->where('status', 1)
                    ->sum('amount');

    $availableBalance = $totalEarnings - $totalWithdrawn;
    
    // Get the currency symbol dynamically
    $currencySymbol = $therpist->currency ?? 'AED'; // Default to INR if currency is not set
	

@endphp --}}

@php
    $therapistId = $therpist->user_id ?? null;

    $availableBalance = \App\Models\TherapistDetails::where('user_id', $therapistId)
                    ->value('wallet');
    
    // Get the currency symbol dynamically
    $currencySymbol = $therpist->currency ?? 'AED'; // Default to INR if currency is not set
	

@endphp
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <!--<td class="text-center">
                            <img class="therapist-avatar mx-auto" 
                                 src="{{asset('public')}}/{{$therpist->profile_photo ?? 'profile_photos/idPrULcRyukIz1z1tVC1YTZqZfITN28EuCy1sKk0.png'}}" 
                                 alt="{{$therpist['first_name']}}">
                        </td>-->
                        <td>
                            <div class="therapist-name">{{$therpist['first_name'].' '.$therpist['middle_name'].' '.$therpist['last_name']}}</div>
                            <div class="therapist-email">{{$therpist['email']}}</div>
                        </td>
                        <td>
                            <span class="cell-text">{{$therpist['specialization']}}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{$therpist['reg_no']}}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{$therpist['qualification']}}</span>
                        </td>
                        <td>
                            @if($therpist['aproovestatus'] == 2)
                                <label class="status-toggle-wrapper">
                                    <input type="checkbox" class="status-toggle" data-id="{{ $therpist['id'] }}"
                                        {{ $therpist['status'] == 1 ? 'checked' : '' }} />
                                    <span class="switch-track">
                                        <span class="switch-thumb"></span>
                                    </span>
                                    <span class="status-text">
                                        {{ $therpist['status'] == 1 ? '' : '' }}
                                    </span>
                                </label>
                            @else
                                {!! status_dropdown(
                                    $therpist['aproovestatus'], 
                                    'approove-status-dropdown', 
                                    'approove-status-dropdown', 
                                    $therpist['id']
                                ) !!}
                            @endif
                        </td>
						
						  <td class="text-center">
							<div class="premty6ium-balance">
								<span class="curyttrency-symbol">{{ $currencySymbol }}</span>
								<span class="availyuable-balance">{{ number_format($availableBalance, 2) }}</span>
							</div>
					      </td>


                        <td>
                            <div class="action-btn-group justify-center">
                                <a href="{{route('admin.theraphistform',['id'=>$therpist->id])}}" 
                                   data-id="{{$therpist['id']}}"
                                   class="btn-edit" 
                                   title="Edit Therapist">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.RemoveData', ['id' => $therpist->id, 'type' => 'therapist']) }}"
                                   onclick="return confirm('Are you sure you want to delete this therapist?')"
                                   class="btn-delete"
                                   title="Delete Therapist">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <h3 class="no-data-title">No therapists found</h3>
                                <p class="no-data-subtitle">Start by adding your first therapist</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
<style>
/* Premium Balance Styling */
.premium-balance {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 4px 8px;
    border-radius: 8px;
    background: linear-gradient(145deg, #8c0813, #078d88);
    color: #fff;
    font-size: 16px;
    font-weight: bold;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.premium-balance:hover {
    transform: scale(1.05);
    box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
}

/* Currency symbol style */
.currency-symbol {
    font-size: 20px;
    margin-right: 5px;
}

/* Available balance style */
.available-balance {
    font-size: 18px;
    letter-spacing: 0.5px;
}
</style>
<script>
$(document).ready(function(){
    // Approval Status Dropdown Change
    $(document).on('change', '.approove-status-dropdown', function(){
        var $dropdown = $(this);
        var approovestatus = $dropdown.val();
        var id = $dropdown.closest('tr').find('a[data-id]').data('id');
        
        if (!id) {
            showToast('error', 'Tharapist Not Found!');
            return;
        }
        
        $.ajax({
            url: "{{ route('admin.therapist.aproove.update') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: id,
                status: approovestatus 
            },
            success: function(response){
                if(response.success){
                    showToast('success', 'Status updated successfully!');
                    if(approovestatus == 2){
                        location.reload();
                    }
                } else {
                    showToast('error', 'Something Went Wrong!');
                }
            },
            error: function(xhr){
                console.error('Error:', xhr);
                showToast('error', 'Network error occured!');
            }
        });
    });

    // Status Toggle Switch
    //$('.status-toggle').change(function(){
		$(document).on('change', '.status-toggle', function(){
        var $checkbox = $(this);
        var therapistId = $checkbox.data('id');
        var status = $checkbox.is(':checked') ? 1 : 0;
		
	

        $.ajax({
            url: "{{ route('admin.therapist.status.update') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: therapistId,
                status: status
            },
            success: function(response){
                if(response.success){
                    var text = status == 1 ? '' : '';
                    $checkbox.closest('label').find('.status-text').text(text);
                    showToast('success', 'Status updated successfully!');
                } else {
                    showToast('error', 'Something went wrong!');
                }
            },
            error: function(xhr){
                showToast('error', 'Network error occured!');
            }
        });
    });
});
</script>