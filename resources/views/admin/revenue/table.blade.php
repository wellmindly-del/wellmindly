<div class="table-card">
    <div class="table-wrapper">
        <table class="payment-table" id="search-table">
            <thead> 
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th>COUNSELLOR NAME</th>
                    <th>ACCOUNT HOLDER</th>
                    <th>REQUEST AMOUNT</th> 
                    <th>STATUS</th>
                    <th>AVAILABLE BALANE</th>
				
                    <th>REQUEST AT</th>
                    <th class="text-center" style="width: 150px;">ACTION</th>
                    <th class="text-center" style="width: 100px;">RECEIPT</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($paymentrequests) && count($paymentrequests) > 0)
                    @foreach($paymentrequests as $paymentrequest)
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="cell-text-bold">
                                {{ $paymentrequest->therapistdetail->first_name }}  {{ $paymentrequest->therapistdetail->middle_name }} {{ $paymentrequest->therapistdetail->last_name ?? '' }}
                            </div>
                        </td>
                        <td>
                            <span class="cell-text">{{ $paymentrequest->account_holder_name ?? 'N/A' }}</span>
                        </td>
							@php
                            $therapistId = $paymentrequest->therapist_id ?? null;
                            $currency = $paymentrequest->therapistdetail->currency ?? 'AED'; // default ₹ if null
                            @endphp
                        <td>
                            <span class="cell-text-bold">{{ $currency }}{{ number_format($paymentrequest->amount ?? 0, 2) }}</span>
                        </td>
                        <td>
                            @if($paymentrequest->status == 0)
                                <span class="status-badge status-pending">
                                    <span class="status-dot"></span>
                                    Pending
                                </span>
                            @elseif($paymentrequest->status == 1)
                                <span class="status-badge status-approved">
                                    <span class="status-dot"></span>
                                    Approved
                                </span>
                            @elseif($paymentrequest->status == 2)
                                <span class="status-badge status-rejected">
                                    <span class="status-dot"></span>
                                    Rejected
                                </span>
                            @endif
                        </td>
						@php
                            $therapistId = $paymentrequest->therapist_id ?? null;
                            // Get latest earning record
                            $earning = \App\Models\TherapistEarning::where('therapist_id', $therapistId)
                                        ->latest()
                                        ->first();

                            // Total earnings
                            $totalEarnings = \App\Models\TherapistEarning::where('therapist_id', $therapistId)
                                                ->where('payment_type', 'credit')
                                                ->sum('therapist_fee');

                            // Total approved withdrawals
                            $totalWithdrawn = \App\Models\WithdrawalRequest::where('therapist_id', $therapistId)
                                                ->where('status', 1)
                                                ->sum('amount');

                            // Calculate available balance
                            $availableBalance = $totalEarnings - $totalWithdrawn;

                            // Show stored amount if exists else calculated balance
                            $displayBalance = $earning && $earning->amount !== null 
                                                ? $earning->amount 
                                                : $availableBalance;
                        @endphp

                        <td class="text-center">
                            <span class="cell-text-bold">{{ $currency }} {{ number_format($displayBalance, 2) }}</span>
                        </td>

                        <td>
                            <span class="cell-text">{{ $paymentrequest->created_at->format('M d, Y') }}</span>
                            <div style="font-size: 0.7rem; color: #9ca3af;">
                                {{ $paymentrequest->created_at->format('h:i A') }}
                            </div>
                        </td>
                        <td>
                            <div class="action-btn-group">
                                @if($paymentrequest->status == 0)
                                    <button type="button"
                                            class="btn-action btn-update"
                                            data-modal-toggle="update-payment-modal"
                                            onclick="updatePaymentId({{ $paymentrequest->id }})"
                                            title="Update Status">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>
                                @else
                                    <span class="cell-text" style="text-align: center; display: block;">--</span>
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            @if($paymentrequest->id)
                                <a href="{{ route('admin.withdrawal.view', $paymentrequest->id) }}"
                                   class="btn-action btn-view"
                                   title="View Details">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>
                            @else
                                <span class="cell-text">--</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <h3 class="no-data-title">No payment requests found</h3>
                                <p class="no-data-subtitle">Payment requests will appear here when therapists submit withdrawal requests</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>