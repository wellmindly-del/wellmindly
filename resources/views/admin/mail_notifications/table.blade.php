<div class="table-card">
    <div class="table-wrapper">
        <table class="mail-table" id="search-table">
            <thead>
                <tr>
                    <th width="60">#</th>
                    <th>Title</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th width="110">Status</th>
                    <th width="100">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mails as $mail)
                <tr>
                    <td data-label="#">{{ $loop->iteration }}</td>
                    <td data-label="Title"><strong>{{ $mail->title }}</strong></td>
                    <td data-label="Subject">{{ $mail->subject }}</td>
                    <td data-label="Message">{{ $mail->message }}</td>
                    <td data-label="Status>
                        @if($mail->status == 'Active')
                            <span class="status-badge status-active">Active</span>
                        @else
                            <span class="status-badge status-inactive">Inactive</span>
                        @endif
                    </td>
                    <td>
                        {{--
                            ✅ FIX: onclick + data-bs-toggle saath nahi chalte.
                            Ab sirf data-* attributes lagaye hain button pe.
                            show.bs.modal event se PEHLE data fill hoga.
                        --}}
                        <button class="action-btn btn-edit"
                            data-bs-toggle="modal"
                            data-bs-target="#editModal"
                            data-id="{{ $mail->id }}"
                            data-title="{{ addslashes($mail->title) }}"
                            data-subject="{{ addslashes($mail->subject) }}"
                            data-message="{{ addslashes($mail->message) }}"
                            data-dynamic_fields="{{ addslashes($mail->dynamic_fields) }}"
                            data-status="{{ $mail->status }}"
                            title="Edit">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>

                        {{-- Delete Button --}}
                        <form action="{{ route('mail.delete') }}" method="POST" style="display:inline;" class="delete-form">
                            @csrf
                            <input type="hidden" name="id" value="{{ $mail->id }}">
                            <button type="submit" class="action-btn btn-delete" title="Delete">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:3rem; color:#9ca3af;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin:0 auto 10px; display:block; color:#d1d5db;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18V8l-9 6-9-6v8z"/>
                        </svg>
                        <p style="margin:0; font-weight:500;">No Mail Notifications Found</p>
                        <small>Start by adding your first notification</small>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function reinitializeTable() {
        if ($.fn.DataTable && $('#search-table').length) {
            if ($.fn.DataTable.isDataTable('#search-table')) {
                $('#search-table').DataTable().destroy();
            }
            $('#search-table').DataTable({
                pageLength: 10,
                ordering: true,
                searching: true,
                language: {
                    search: "Search notifications:",
                    lengthMenu: "Show _MENU_ mails per notifications",
                    info: "Showing _START_ to _END_ of _TOTAL_ notifications",
                    infoEmpty: "No notifications available",
                    zeroRecords: "No matching notifications found"
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        reinitializeTable();
    });
</script>