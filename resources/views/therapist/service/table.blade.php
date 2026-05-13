<div class="table-card">
    <div class="table-wrapper">
        <table class="data-table" id="search-table">
            <thead>
                <tr>
                    <th style="width: 60px;" class="text-center">SR. NO.</th>
                    <th>SERVICE NAME</th>
                    <th>PRICE</th>
                    <!-- <th>PRICE (OUTSIDE)</th> -->
                    <th>DURATION</th>
                    <th class="text-center">STATUS</th>
                    <th class="text-center" style="width: 120px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($services) && count($services) > 0)
                    @foreach($services as $service)
                        <tr>
                            <td class="text-center">
                                <span style="font-weight: 500; color: #6b7280;">{{ $loop->iteration }}</span>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1f2937;" 
                                     title="{{ Str::limit($service->serviceDetails->service_details ?? 'No description', 50) }}">
                                    {{ $service->serviceDetails->service_name ?? 'N/A' }}
                                </div>
                            </td>
                            <td>
                                <span style="color: #374151; font-weight: 500;">
                                    {{ get_currency_symbole($service->serviceDetails->currency ?? 'INR') }}{{ $service->serviceDetails->price ?? '0' }}
                                </span>
                            </td>
                            <!-- <td>
                                <span style="color: #374151; font-weight: 500;">
                                    ${{ $service->serviceDetails->price_outside_india ?? '0' }}
                                </span>
                            </td> -->
                            <td>
                                <span style="color: #6b7280;">
                                    {{ $service->serviceDetails->service_duration ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <label class="switch">
                                    <input type="checkbox" class="status-toggle" 
                                           data-id="{{ $service->id }}" 
                                           {{ $service->status == 1 ? 'checked' : '' }}>
                                    <span class="slider"></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('therapist.editservice', $service->id) }}" 
                                   class="btn-action btn-edit" title="Edit Service">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <a href="{{ route('therapist.service.delete', $service->id) }}" 
                                   class="btn-action btn-delete delete-service-btn" title="Delete Service">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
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