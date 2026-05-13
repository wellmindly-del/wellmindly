<div class="table-card">
    <div class="table-wrapper">
        <table class="coupon-table" id="search-table">
            <thead>
                <tr>
                    <th class="text-center" style="width: 60px;">SR. NO.</th>
                    <th>COUPON CODE</th>
                    <th>START DATE</th>
                    <th>END DATE</th>
                    <th>DISCOUNT %</th>
                    <th>USAGE LIMIT</th>
                    <th>USED COUNT</th>
                    <th>ONCE/USER</th>
                    <th>STATUS</th>
                    <th class="text-center" style="width: 200px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($coupons) && count($coupons) > 0)
                    @foreach($coupons as $coupon)
                    @php
                        $isExpired = !empty($coupon->end_date) && \Carbon\Carbon::parse($coupon->end_date)->lt(now());
                        $finalStatus = $isExpired ? 2 : $coupon->status;
                    @endphp
                    <tr>
                        <td class="text-center">
                            <span class="sr-number">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="coupon-code">{{ $coupon->code ?? 'N/A' }}</div>
                        </td>
                        <td>
                            <span class="cell-text">{{ $coupon->start_date ? \Carbon\Carbon::parse($coupon->start_date)->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $coupon->end_date ? \Carbon\Carbon::parse($coupon->end_date)->format('M d, Y') : 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $coupon->discount_percent . '%' ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $coupon->usage_limit ?? 'N/A' }}</span>
                        </td>
                        <td>
                            <span class="cell-text">{{ $coupon->used_count ?? '0' }}</span>
                        </td>
                        <td>
                            <span class="cell-text {{ $coupon->once_per_user == 1 ? 'text-green-600' : 'text-red-600' }}">
                                {{ $coupon->once_per_user == 1 ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td>
                            @if($finalStatus == 1)
                                <span class="status-badge status-active">
                                    <span class="status-dot"></span>
                                    Active
                                </span>
                            @elseif($finalStatus == 2)
                                <span class="status-badge status-expired">
                                    <span class="status-dot"></span>
                                    Expired
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    <span class="status-dot"></span>
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btn-group">
                                @if($finalStatus == 1)
                                <button data-modal-target="couponMailModal"
                                        data-modal-toggle="couponMailModal"
                                        data-code="{{ $coupon->code }}"
                                        data-id="{{ $coupon->id }}"
                                        type="button"
                                        class="btn-action btn-mail"
                                        title="Send Mail">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                                    </svg>
                                </button>
                                @endif

                                <a href="{{ route('admin.coupons.history', $coupon->id) }}"
                                   class="btn-action btn-history"
                                   title="View History">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </a>

                                <a href="{{ route('admin.coupon.usedBookings', $coupon->id) }}"
                                   class="btn-action btn-view"
                                   title="View Used Bookings">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>

                                <a href="javascript:void(0)" 
                                   data-modal-toggle="add-coupon-modal" 
                                   data-id="{{$coupon->id}}" 
                                   class="btn-action btn-edit edit-coupon-modal"
                                   title="Edit Coupon">
                                    <svg fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z"/>
                                        <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd"/>
                                    </svg>
                                </a>

                                <a href="javascript:void(0)" 
                                   onclick="document.getElementById('coupanid').value={{$coupon->id}}" 
                                   data-modal-toggle="delete-coupon-modal" 
                                   class="btn-action btn-delete"
                                   title="Delete Coupon">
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
                        <td colspan="10">
                            <div class="no-data-state">
                                <svg class="no-data-icon mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                                <h3 class="no-data-title">No coupons found</h3>
                                <p class="no-data-subtitle">Start by adding your first coupon</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>