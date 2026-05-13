<div class="table-card">
    <div class="table-wrapper">
        <table class="customer-table" id="customer-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">
                        <input id="checkbox-all" type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </th>
                    <th>NAME</th>
                    <th>PHONE NUMBER</th>
                    <th>CONCERNS / ISSUES</th>
                    <th>STATUS</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customerlist as $customers)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </td>
                    <td>
                        <div class="flex items-center gap-3">
                            <img class="customer-avatar" 
                                 src="{{asset('public')}}/{{$customers->detail->profile_photo ?? 'profile_photos/idPrULcRyukIz1z1tVC1YTZqZfITN28EuCy1sKk0.png'}}" 
                                 alt="{{$customers->name ?? ''}}">
                            <div>
                                <div class="customer-name">{{$customers->name ?? ''}}</div>
                                <div class="customer-email">{{$customers->email ?? ''}}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="cell-text">{{$customers->detail->phone_number ?? 'N/A'}}</span>
                    </td>
                    <td>
                        @php
                            $concernRaw = $customers->detail->concerns ?? "N/A";
                            if (is_string($concernRaw)) {
                                $concern = json_decode($concernRaw, true) ?? [];
                            } else {
                                $concern = $concernRaw;
                            }
                            $concernText = is_array($concern) ? implode(', ', $concern) : $concern;
                        @endphp
                        <span class="cell-text cell-text-truncate" title="{{ $concernText }}">
                            {{ \Illuminate\Support\Str::limit($concernText, 30, '...') }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center">
                            <div class="h-2.5 w-2.5 rounded-full bg-green-400 mr-2"></div>
                            <span class="cell-text">Active</span>
                        </div>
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
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        <div class="pagination-info">
            Showing <span>{{ $customerlist->firstItem() ?? 0 }}</span> to 
            <span>{{ $customerlist->lastItem() ?? 0 }}</span> of 
            <span>{{ $customerlist->total() }}</span> results
        </div>

        <div class="pagination-controls">
            @if ($customerlist->onFirstPage())
                <button disabled class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
            @else
                <a href="javascript:void(0)" onclick="fetchTable('{{ $customerlist->previousPageUrl() }}')" class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </a>
            @endif

            <div class="flex items-center gap-1">
                @php
                    $current = $customerlist->currentPage();
                    $last = $customerlist->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                @endphp

                @if($start > 1)
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $customerlist->url(1) }}')" class="pagination-number">1</a>
                    @if($start > 2)
                        <span class="pagination-dots">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-number active">{{ $page }}</span>
                    @else
                        <a href="javascript:void(0)" onclick="fetchTable('{{ $customerlist->url($page) }}')" class="pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="pagination-dots">...</span>
                    @endif
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $customerlist->url($last) }}')" class="pagination-number">{{ $last }}</a>
                @endif
            </div>

            @if ($customerlist->hasMorePages())
                <a href="javascript:void(0)" onclick="fetchTable('{{ $customerlist->nextPageUrl() }}')" class="pagination-btn">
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
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('users-search');
    const table = document.getElementById('customer-table');
    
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
        document.getElementById('customer-data').innerHTML = data;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    })
    .catch(err => console.error('Error fetching table:', err));
    return true;
}
</script>