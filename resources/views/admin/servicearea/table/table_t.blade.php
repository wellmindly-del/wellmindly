<div class="table-card">
    <div class="table-wrapper">
        <table class="area-table" id="servicearea-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">
                        <input id="checkbox-all" type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </th>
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
                            <input type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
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

    {{-- Pagination --}}
    @if(isset($serviceAreas) && $serviceAreas->hasPages())
    <div class="pagination-container">
        <div class="pagination-info">
            Showing <span>{{ $serviceAreas->firstItem() ?? 0 }}</span> to 
            <span>{{ $serviceAreas->lastItem() ?? 0 }}</span> of 
            <span>{{ $serviceAreas->total() }}</span> results
        </div>

        <div class="pagination-controls">
            @if ($serviceAreas->onFirstPage())
                <button disabled class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
            @else
                <a href="javascript:void(0)" onclick="fetchTable('{{ $serviceAreas->previousPageUrl() }}')" class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </a>
            @endif

            <div class="flex items-center gap-1">
                @php
                    $current = $serviceAreas->currentPage();
                    $last = $serviceAreas->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                @endphp

                @if($start > 1)
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $serviceAreas->url(1) }}')" class="pagination-number">1</a>
                    @if($start > 2)
                        <span class="pagination-dots">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-number active">{{ $page }}</span>
                    @else
                        <a href="javascript:void(0)" onclick="fetchTable('{{ $serviceAreas->url($page) }}')" class="pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="pagination-dots">...</span>
                    @endif
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $serviceAreas->url($last) }}')" class="pagination-number">{{ $last }}</a>
                @endif
            </div>

            @if ($serviceAreas->hasMorePages())
                <a href="javascript:void(0)" onclick="fetchTable('{{ $serviceAreas->nextPageUrl() }}')" class="pagination-btn">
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
    const searchInput = document.getElementById('servicearea-search');
    const table = document.getElementById('servicearea-table');
    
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
        document.getElementById('servicearea-data').innerHTML = data;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    })
    .catch(err => console.error('Error fetching table:', err));
    return true;
}

// Checkbox functionality
document.addEventListener('DOMContentLoaded', () => {
    const checkboxAll = document.getElementById('checkbox-all');
    if (checkboxAll) {
        checkboxAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
});
</script>