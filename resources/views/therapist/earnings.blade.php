@extends('therapist.template.layout')
@section('title', 'Therapist Earnings - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
@endsection

@section('main')
<main>

    {{-- Page Header --}}
    <div class="page-header-card">

        {{-- Breadcrumb --}}

		        <nav class="breadcrumb-container" style="margin-bottom: 0.75rem;">
            <a href="{{ route('therapist.dashboard') }}" class="breadcrumb-item">
                <svg fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px;">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
                Home
            </a>
            <svg class="breadcrumb-separator" fill="currentColor" viewBox="0 0 20 20" style="width: 16px; height: 16px; color: #9ca3af;">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
            </svg>

            <span class="breadcrumb-item active">Earnings</span>
        </nav>

        {{-- Title --}}
        <div class="page-title-section">
            <div class="page-title-wrapper">
                <div class="page-icon">
                    💰
                </div>
                <div>
                    <h1 class="page-title">My Earnings</h1>
                    <p class="page-subtitle">Track your completed therapy payments</p>
                </div>
            </div>
        </div>
    </div>


    {{-- Earnings Table --}}
    <div class="table-card">
        <div class="table-wrapper">
            <table class="data-table" id="search-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width:70px;">SR NO.</th>

						
                        <th>PAYMENT TYPE</th>
						<th> AMOUNT</th>
                        <th class="text-center">MESSAGE</th>
                        <th> DATE & TIME</th>
                        <th class="text-center" style="width:120px;">INVOICE</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($earnings as $earning)
                        <tr>

                            {{-- SR --}}
                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>


                            {{-- Payment Type --}}
                            <td>
                                <strong>{{ ucfirst(str_replace('_',' ',$earning->payment_type)) }} </strong>
                            </td>
							
                            <td>
                            <strong>
                                @if($earning->payment_type === 'credit')
                                    <span style="color: green;">+ {{ $earning->currency ?? 'INR' }} {{ number_format($earning->therapist_fee, 2) }}</span>
                                @elseif($earning->payment_type === 'debit')
                                    <span style="color: red;">- {{ $earning->currency ?? 'INR' }} {{ number_format($earning->therapist_fee, 2) }}</span>
                                @else
                                    {{ $earning->currency ?? 'INR' }} {{ number_format($earning->therapist_fee, 2) }}
                                @endif
                            </strong>
                            </td>

                            {{-- Message --}}
                                <td>
                                @if($earning->keyword == "booking-payment")
                                    <span class="status-badge status-completed">
                                        <span class="status-dot"></span>
                                        Service Payment Credited 💸
                                    </span>
                                @elseif($earning->keyword == "payment-withdrawal")
                                    <span class="status-badge status-completed">
                                        <span class="status-dot"></span>
                                        Withdrawal Amount Successfully Debited 💸
                                    </span>
                                @else
                                    --
                                @endif

                                @if($earning->rel_id && $earning->keyword == "booking-payment")
                                    <a href="{{ route('therapist.booking.details', $earning->rel_id) }}" 
                                    class="bg-[#c4f3cd] hover:bg-[#34c439] transition-all duration-300 ease-in-out font-semibold px-2 py-1 rounded-lg shadow-md">
                                    View
                                    </a>
                                @else
                                    <a href="{{ route('therapist.withdrawal.view', $earning->rel_id) }}" 
                                    class="bg-[#f6cbc6] hover:bg-[#f56177] transition-all duration-300 ease-in-out font-semibold px-2 py-1 rounded-lg shadow-md">
                                    View
                                    </a>
                                @endif
                            </td>

                            {{-- Date --}}
                            <td>
                                {{ \Carbon\Carbon::parse($earning->created_at)->format('M d, Y h:i A') }}
                            </td>

                            {{-- Invoice --}}
                            <td class="text-center">
                                @if($earning->payment_type == 'credit')
                                <a href="{{ route('therapist.invoice.generate', $earning->id) }}"
                                   class="btn-action btn-view"
                                   title="Download Invoice">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                    <polyline points="10 9 9 9 8 9"></polyline>
                                    </svg>
                                </a>
                                @else
                                    <span>--</span>
                                @endif
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="no-data-state">
                                    <h3 class="no-data-title">No Transactions Found</h3>
                                    <p class="no-data-subtitle">
                                        Completed therapy payments will appear here
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</main>
@endsection
