<div class="table-card">
    <div class="table-wrapper">
        <table class="campaign-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width:60px;">SR. NO.</th>
                    <th>CAMPAIGN NAME</th>
                    <th>TYPE</th>
                    <th>MAIL FROM</th>
                    <th>START DATE</th>
                    <th>END DATE</th>
                    <th>USERS</th>
                    <th>STATUS</th>
                    <th class="text-center" style="width:140px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($campaigns) && count($campaigns) > 0)
                    @foreach($campaigns as $campaign)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td>
                            <div style="font-weight:500;color:#1f2937;">
                                {{ \Illuminate\Support\Str::limit($campaign->name, 30, '...') }}
                            </div>
                            @if($campaign->description)
                                <div style="font-size:.7rem;color:#9ca3af;margin-top:2px;">
                                    {{ \Illuminate\Support\Str::limit($campaign->description, 35, '...') }}
                                </div>
                            @endif
                        </td>

                        <td>
                            @if($campaign->type === 'onetime')
                                <span class="type-badge type-onetime">One Time</span>
                            @else
                                <span class="type-badge type-recursive">Recursive</span>
                            @endif
                        </td>

                        <td>
                            <span style="font-size:.75rem;color:#374151;">{{ $campaign->mail_from }}</span>
                        </td>

                        <td>
                            {{ $campaign->start_date ? \Carbon\Carbon::parse($campaign->start_date)->format('M d, Y') : 'N/A' }}
                        </td>

                        <td>
                            {{ $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('M d, Y') : '—' }}
                        </td>

                        <td>
                            <span class="user-chip">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                               {{-- {{ $campaign->campaignUsers->count() }} users --}} 

{{ $campaign->users->count() + $campaign->subscribers->count() }}
                            </span>
                        </td>

                        <td>
                            @php
                                $statusClasses = [
                                    'active'   => 'bg-green',
                                    'inactive' => 'bg-red',
                                    'draft'    => 'bg-gray',
                                ];
                                $badgeClass = $statusClasses[strtolower($campaign->status)] ?? 'bg-gray';
                            @endphp
                            <span class="status-badge {{ $badgeClass }} capitalize">
                                {{ ucfirst($campaign->status) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div style="display:flex;gap:.35rem;justify-content:center;align-items:center;">

                                                            {{-- ✅ Mail Log Button --}}
                                <a href="{{ route('admin.campaigns.logs', $campaign->id) }}" class="btn-log">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    Logs
                                </a>

                                <a href="{{ route('admin.campaigns.edit', $campaign->id) }}" class="btn-edit">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    Edit
                                </a>
                                <button type="button" class="btn-delete" data-id="{{ $campaign->id }}" onclick="deletedata(this)"> 
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="9">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                                </svg>
                                <h3 class="no-data-title">No campaigns found</h3>
                                <p class="no-data-subtitle">Create a new campaign to get started</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
<style>
.btn-log {
    display:inline-flex; align-items:center; gap:.3rem;
    padding:.3rem .6rem;
    background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
    color:#fff; font-size:.7rem; font-weight:500; border-radius:.375rem;
    text-decoration:none; transition:all .15s ease;
    box-shadow:0 1px 4px rgba(13,148,136,.25);
}
.btn-log:hover { transform:translateY(-1px); box-shadow:0 2px 8px rgba(13,148,136,.4); color:#fff; }
.btn-log svg { width:13px; height:13px; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    if ($.fn.DataTable && $('#campaign-table').length) {
        if ($.fn.DataTable.isDataTable('#campaign-table')) {
            $('#campaign-table').DataTable().destroy();
        }
        $('#campaign-table').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            language: {
                search: "Search campaigns:",
                lengthMenu: "Show _MENU_ campaigns per page",
                info: "Showing _START_ to _END_ of _TOTAL_ campaigns",
                infoEmpty: "No campaigns available",
                zeroRecords: "No matching campaigns found"
            }
        });
    }
});
</script>
