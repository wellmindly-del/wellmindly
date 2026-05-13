<div class="table-card">
    <div class="table-wrapper">
        <table class="service-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th class="text-center" style="width: 60px;">DP</th>
                    <th>SERVICE NAME</th>
                    <th>SERVICE AREA</th>
                    <th>DURATION</th>
                    <th style="width: 120px;">STATUS</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($services) && count($services) > 0)
                    @foreach($services as $service)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <td class="text-center">
                            <img class="service-avatar mx-auto" 
                                 src="{{asset('public')}}/{{$service->service_image ?? 'profile_photos/idPrULcRyukIz1z1tVC1YTZqZfITN28EuCy1sKk0.png'}}" 
                                 alt="{{$service->service_name ?? ''}}">
                        </td>
                        <td>
                            <div class="service-name" title="{{ Str::limit($service->service_details ?? 'No description', 50) }}">
                                {{$service->service_name ?? 'N/A'}}
                            </div>
                        </td>
                        <td>
                            <span class="cell-text">{{ $service->serviceArea->name ?? $service->service_area }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $service->service_duration ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <label class="status-toggle-wrapper">
                                <input type="checkbox" class="status-toggle toggle-service-status" 
                                       data-id="{{ $service->id }}"
                                       {{ $service->status == 'active' ? 'checked' : '' }}>
                                <span class="switch-track">
                                    <span class="switch-thumb"></span>
                                </span>
                            </label>
                        </td>
                        <td>
                            <div class="action-btn-group justify-center">
                                <a href="{{ route('admin.service.edit', $service->id) }}" 
                                   class="btn-edit" 
                                   title="Edit Service">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.service.delete', $service->id) }}"
                                   onclick="return confirm('Are you sure you want to delete this service?')"
                                   class="btn-delete"
                                   title="Delete Service">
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
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <h3 class="no-data-title">No services found</h3>
                                <p class="no-data-subtitle">Start by adding your first service</p>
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
    $(document).on('change', '.toggle-service-status', function(){
        var $checkbox = $(this);
        var serviceId = $checkbox.data('id');
        var status = $checkbox.is(':checked') ? 'active' : 'inactive';
		
		
        console.log("Service ID: " + serviceId);
        console.log("Status: " + status);  // Log to check the value

        $.ajax({
            url: "{{ route('admin.service.status.toggle') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: serviceId,
                status: status
            },
            success: function(response){
                if(response.success){
                    showToast('success', 'Status updated successfully');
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