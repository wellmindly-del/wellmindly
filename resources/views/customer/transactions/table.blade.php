<div class="table-card">
    <div class="table-wrapper">
        <table class="payment-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th>CUSTOMER</th>
                    <th>COUNSELLOR</th>
                    <th>AMOUNT</th>
                    <th>STATUS</th>
                    <th>CREATED AT</th>
                    <th class="text-center" style="width: 100px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($transactions) && count($transactions) > 0)
                    @foreach($transactions as $transaction)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ ($transactions->currentPage() - 1) * $transactions->perPage() + $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="cell-text-bold">
                                {{ $transaction->booking->customer->name ?? 'N/A' }} 
                            </div>
                        </td>
                        <td>
                            <span class="cell-text">{{ $transaction->booking->therapist->name ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text-bold uppercase">{{ strtoupper($transaction->currency ?? '') }} {{ number_format($transaction->amount ?? 0, 2) }}</span>
                        </td>
                        <td>
                            @if($transaction->status == 'succeeded')
                                <span class="status-badge status-approved">
                                    <span class="status-dot"></span>
                                    Success
                                </span>
                            @else
                                <span class="status-badge status-rejected">
                                    <span class="status-dot"></span>
                                    Failed
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="cell-text">{{ $transaction->created_at->format('M d, Y') }}</span>
                            <div style="font-size: 0.7rem; color: #9ca3af;">
                                {{ $transaction->created_at->format('h:i A') }}
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('cook.booking.details', $transaction->booking_id) }}"
                               class="btn-action btn-view"
                               title="View Details">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <h3 class="no-data-title">No transactions found</h3>
                                <p class="no-data-subtitle">Transactions will appear here when bookings are made</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    
    @if(isset($transactions) && $transactions->hasPages())
    <div style="padding: 1rem; border-top: 1px solid #e5e7eb;">
        {{ $transactions->links() }}
    </div>
    @endif
</div>