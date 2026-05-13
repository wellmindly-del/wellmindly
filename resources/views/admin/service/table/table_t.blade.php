<div class="table-card">
    <div class="table-wrapper">
        <table class="service-table" id="service-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">
                        <input id="checkbox-all" type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </th>
                    <th>SERVICE NAME</th>
                    <th>SERVICE AREA</th>
                    <th>DURATION</th>
                    <th>STATUS</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($services) && count($services) > 0)
                    @foreach($services as $service)
                    <tr>
                        <td class="text-center">
                            <input type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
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
                            <div class="flex items-center">
                                <div class="h-2.5 w-2.5 rounded-full {{ $service->status == 'active' ? 'bg-green-400' : 'bg-red-400' }} mr-2"></div>
                                <span class="cell-text">{{ ucfirst($service->status ?? 'N/A') }}</span>
                            </div>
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
                        <td colspan="6">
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

    {{-- Pagination --}}
    @if(isset($services) && $services->hasPages())
    <div class="pagination-container">
        <div class="pagination-info">
            Showing <span>{{ $services->firstItem() ?? 0 }}</span> to 
            <span>{{ $services->lastItem() ?? 0 }}</span> of 
            <span>{{ $services->total() }}</span> results
        </div>

        <div class="pagination-controls">
            @if ($services->onFirstPage())
                <button disabled class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
            @else
                <a href="javascript:void(0)" onclick="fetchTable('{{ $services->previousPageUrl() }}')" class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </a>
            @endif

            <div class="flex items-center gap-1">
                @php
                    $current = $services->currentPage();
                    $last = $services->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                @endphp

                @if($start > 1)
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $services->url(1) }}')" class="pagination-number">1</a>
                    @if($start > 2)
                        <span class="pagination-dots">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-number active">{{ $page }}</span>
                    @else
                        <a href="javascript:void(0)" onclick="fetchTable('{{ $services->url($page) }}')" class="pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="pagination-dots">...</span>
                    @endif
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $services->url($last) }}')" class="pagination-number">{{ $last }}</a>
                @endif
            </div>

            @if ($services->hasMorePages())
                <a href="javascript:void(0)" onclick="fetchTable('{{ $services->nextPageUrl() }}')" class="pagination-btn">
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <button disabled class="pagination-btn">
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            @endif
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('service-search');
    const table = document.getElementById('service-table');
    
    if (searchInput && table) {
        const rows = table.querySelectorAll('tbody tr');
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }
});

function fetchTable(url) {
    fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('service-data').innerHTML = data;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    })
    .catch(err => console.error('Error fetching table:', err));
    return true;
}
</script>