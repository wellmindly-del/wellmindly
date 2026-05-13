{{-- views/admin/therapy/table/table_t.blade.php --}}
<div class="table-card">
    <div class="table-wrapper">
        <table class="therapist-table" id="therapist-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 50px;">
                        <input id="checkbox-all" type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </th>
                    <th>NAME</th>
                    <th>SPECIALIZATION</th>
                    <th>REGISTRATION NO.</th>
                    <th>QUALIFICATION</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @foreach($therapylist as $therpist)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded">
                    </td>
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
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="pagination-container">
        <div class="pagination-info">
            Showing <span>{{ $therapylist->firstItem() ?? 0 }}</span> to 
            <span>{{ $therapylist->lastItem() ?? 0 }}</span> of 
            <span>{{ $therapylist->total() }}</span> results
        </div>

        <div class="pagination-controls">
            @if ($therapylist->onFirstPage())
                <button disabled class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </button>
            @else
                <a href="javascript:void(0)" onclick="fetchTable('{{ $therapylist->previousPageUrl() }}')" class="pagination-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Previous
                </a>
            @endif

            <div class="flex items-center gap-1">
                @php
                    $current = $therapylist->currentPage();
                    $last = $therapylist->lastPage();
                    $start = max(1, $current - 2);
                    $end = min($last, $current + 2);
                @endphp

                @if($start > 1)
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $therapylist->url(1) }}')" class="pagination-number">1</a>
                    @if($start > 2)
                        <span class="pagination-dots">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-number active">{{ $page }}</span>
                    @else
                        <a href="javascript:void(0)" onclick="fetchTable('{{ $therapylist->url($page) }}')" class="pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                        <span class="pagination-dots">...</span>
                    @endif
                    <a href="javascript:void(0)" onclick="fetchTable('{{ $therapylist->url($last) }}')" class="pagination-number">{{ $last }}</a>
                @endif
            </div>

            @if ($therapylist->hasMorePages())
                <a href="javascript:void(0)" onclick="fetchTable('{{ $therapylist->nextPageUrl() }}')" class="pagination-btn">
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
    const searchInput = document.getElementById('therapy-search');
    const table = document.getElementById('therapist-table');
    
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
        document.getElementById('therapy-data').innerHTML = data;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    })
    .catch(err => console.error('Error fetching table:', err));
    return true;
}
</script>