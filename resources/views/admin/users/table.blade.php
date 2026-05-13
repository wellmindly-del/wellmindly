<div class="table-card">
    <div class="table-wrapper">
        <table class="customer-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <!--<th class="text-center" style="width: 60px;">DP</th>-->
                    <th>NAME</th>
					<th style="width:150px;">RISK LEVEL</th>
                    <th>PHONE NUMBER</th>
                    <th>CONCERNS / ISSUES</th>
                    <th style="width: 120px;">STATUS</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($customerlist) && count($customerlist) > 0)
                    @foreach($customerlist as $customers)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                      <!--  <td class="text-center">
                            <img class="customer-avatar mx-auto" 
                                 src="{{asset('public')}}/{{$customers->detail->profile_photo ?? 'profile_photos/idPrULcRyukIz1z1tVC1YTZqZfITN28EuCy1sKk0.png'}}" 
                                 alt="{{$customers->detail->full_name ?? ''}}">
                        </td>-->
                        <td>
                            <div class="customer-name">{{$customers->detail->full_name ?? ''}}</div>
                            <div class="customer-email">{{$customers->email ?? ''}}</div>
                        </td>
<td>
    @php
        $riskLevel = 'Not Attempt';

        if ($customers->detail?->is_student == 1) {
            $latestAssessment = \App\Models\Assessment::where('user_id', $customers->id)
                                ->latest()
                                ->first();
            $riskLevel = strtolower($latestAssessment->risk_level ?? 'Not Attempt');
        }

        $colors = [
            'high' => '#dc3545',
            'moderate' => '#fd7e14',
            'low' => '#0d6efd',
            'well' => '#198754',
			'not attempt' => '#6c757d',
        ];

        $selectedColor = $colors[$riskLevel] ?? '#6c757d';
    @endphp

    @if($customers->detail?->is_student == 1)
        <select 
            class="risk-dropdown form-select form-select-sm fw-normal text-white border-0"
            data-user="{{ $customers->id }}"
            style="background-color: {{ $selectedColor }}; 
                   border-radius: 7px; 
                   padding: 2px 10px; 
                   cursor: pointer;">
				   
            <option value="not attempt" {{ $riskLevel == 'not attempt' ? 'selected' : '' }}>⚪ Not Attempt</option>
            <option value="high" {{ $riskLevel == 'high' ? 'selected' : '' }}>🔴 High</option>
            <option value="moderate" {{ $riskLevel == 'moderate' ? 'selected' : '' }}>🟠 Moderate</option>
            <option value="low" {{ $riskLevel == 'low' ? 'selected' : '' }}>🔵 Low</option>
            <option value="well" {{ $riskLevel == 'well' ? 'selected' : '' }}>🟢 Well</option>
        </select>
    @else
        <span class="bg-secondary px-3 py-2">Not Student</span>
    @endif
</td>
                        <td>
                            <span class="cell-text">{{$customers->detail->phone_number ?? 'N/A'}}</span>
                        </td>
                        <td>
                            @php
                                $concernRaw = $customers->detail->concerns ?? null;
                                
                                if (is_array($concernRaw)) {
                                    $concernArr = $concernRaw;
                                } elseif (is_string($concernRaw)) {
                                    $concernArr = json_decode($concernRaw, true) ?? [];
                                } else {
                                    $concernArr = [];
                                }
                                
                                $concernText = implode(', ', $concernArr);
                                $shortConcern = \Illuminate\Support\Str::limit($concernText, 30, '...');
                            @endphp
                            <span class="cell-text cell-text-truncate" title="{{ $concernText }}">
                                {{ $shortConcern }}
                            </span>
                        </td>
                        <td>
                            <label class="status-toggle-wrapper">
                                <input type="checkbox" class="status-toggle" 
                                       data-id="{{ $customers->id }}"
                                       {{ $customers->detail?->status == 1 ? 'checked' : '' }}>
                                <span class="switch-track">
                                    <span class="switch-thumb"></span>
                                </span>
                                <span class="status-text">
                                    {{ $customers->detail?->status == 1 ? '' : '' }}
                                </span>
                            </label>
                        </td>
                        <td>
                            <div class="action-btn-group justify-center">
                                <a href="{{route('admin.customerform',['id'=>$customers->id])}}" 
                                   class="btn-edit" 
                                   title="Edit Customer">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <a href="{{route('admin.RemoveData',['id'=>$customers->id,'type'=>'customer'])}}"
                                   onclick="return confirm('Are you sure you want to delete this customer?')"
                                   class="btn-delete"
                                   title="Delete Customer">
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
                        <td colspan="7">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <h3 class="no-data-title">No customers found</h3>
                                <p class="no-data-subtitle">Start by adding your first customer</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).ready(function(){
    // Status Toggle Switch
    $('.status-toggle').change(function(){
        var $checkbox = $(this);
        var customerId = $checkbox.data('id');
        var status = $checkbox.is(':checked') ? 1 : 0;

        $.ajax({
            url: "{{ route('admin.user.status.toggle') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: customerId,
                status: status
            },
            success: function(response){
                if(response.success){
                    showToast('success', 'Status updated successfully!');
                } else {
                    showToast('error', 'Something went wrong!');
                    $checkbox.prop('checked', !$checkbox.is(':checked'));
                }
            },
            error: function(xhr){
                showToast('error', 'Something went wrong!');
                $checkbox.prop('checked', !$checkbox.is(':checked'));
            }
        });
    });
});
</script>
<script>
document.addEventListener('change', function(e) {

    if (e.target && e.target.classList.contains('risk-dropdown')) {

        let userId = e.target.dataset.user;
        let riskLevel = e.target.value;

        fetch('{{ route("admin.updateCustomerRisk") }}', {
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
            if(data.status) {

                // Update dropdown color (optional)
                const colors = {
                    high: '#dc3545',
                    moderate: '#fd7e14',
                    low: '#0d6efd',
                    well: '#198754'
                };
                e.target.style.backgroundColor = colors[riskLevel] || '#6c757d';

                // Show toast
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