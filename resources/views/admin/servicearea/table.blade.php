<div class="table-card">
    <div class="table-wrapper">
        <table class="area-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th>SERVICE AREA NAME</th>
                    <th>DESCRIPTION</th>
                    <th>CREATED AT</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($serviceAreas) && count($serviceAreas) > 0)
                    @foreach($serviceAreas as $serviceArea)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="area-name">{{ $serviceArea->name ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span class="area-description">{{ Str::limit($serviceArea->description ?? 'No description', 60) }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $serviceArea->created_at ? $serviceArea->created_at->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td>
                            <div class="action-btn-group justify-center">
                                <a href="{{ route('admin.servicearea.edit', $serviceArea->id) }}" 
                                   class="btn-edit" 
                                   title="Edit Service Area">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>
                                <a href="{{ route('admin.servicearea.delete', $serviceArea->id) }}"
                                   onclick="return confirm('Are you sure you want to delete this Service Area?')"
                                   class="btn-delete"
                                   title="Delete Service Area">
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
                        <td colspan="5">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <h3 class="no-data-title">No service areas found</h3>
                                <p class="no-data-subtitle">Start by adding your first service area</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>