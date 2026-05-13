<nav class="navbar">
            <button class="mobile-menu-btn" id="toggleSidebar" aria-label="Toggle menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="15" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <a href="{{route('therapist.index')}}" class="navbar-brand">
                <img src="{{asset('public/assets/img/mindly_logo.png')}}" alt="Mindly Logo">
            </a>

            <div class="navbar-content">
                <!-- <div class="search-box">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.3-4.3"></path>
                    </svg>
                    <input type="text" placeholder="Search anything...">
                </div> -->

                <div class="navbar-actions">
                    <!-- Notification Dropdown -->
                    @include('therapist.template.notification')
 
 {{--
@php
$loggedTherapistId = auth()->id();

// Get latest earning record
$earning = \App\Models\TherapistEarning::where('therapist_id', $loggedTherapistId)
            ->latest()
            ->first();

// Total earnings
$totalEarnings = \App\Models\TherapistEarning::where('therapist_id', $loggedTherapistId)
                    ->where('payment_type', 'credit')
                    ->sum('therapist_fee');

// Total approved withdrawals
$totalWithdrawn = \App\Models\WithdrawalRequest::where('therapist_id', $loggedTherapistId)
                    ->where('status', 1)
                    ->sum('amount');

// Calculate available balance
$availableBalance = $totalEarnings - $totalWithdrawn;

// Show stored amount if exists else calculated balance
$displayBalance = $earning && $earning->amount !== null 
                    ? $earning->amount 
                    : $availableBalance;

// Currency
$currencySymbol = \App\Models\TherapistDetails::where('user_id', $loggedTherapistId)
                    ->value('currency') ?? 'AED';
 @endphp --}}
  
 @php
    $loggedTherapistId = auth()->id();

    $displayBalance = \App\Models\TherapistDetails::where('user_id', $loggedTherapistId)
                    ->value('wallet');
    
    // Get the currency symbol dynamically
    $currencySymbol = $therpist->currency ?? 'AED'; // Default to INR if currency is not set
	

@endphp


 <?php //echo $totalEarnings; echo "<hr>"; echo $totalWithdrawn;  ?>
<div style="
    display: flex;
    align-items: center;
    justify-content: center;
    max-width: 300px;
    padding: 3px 14px;
    border-radius: 9999px;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 1.125rem;
    color: #ffffff;
    background: linear-gradient(135deg, #14b8a6, #2dd4bf, #0ea5a4);
    box-shadow: 0 8px 20px rgba(0, 128, 128, 0.35);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
">
    <div style="
        font-size: 1.5rem;
        margin-right: 12px;
        display: inline-block;
        animation: bounce 1.2s infinite;
    ">
        💰
    </div>
    <div>
	{{ ($currencySymbol ). ' ' .( number_format($displayBalance, 2)) }}
    </div>

    <!-- Inline keyframes for bounce animation -->
    <style>
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }
    </style>
</div>
                    <!-- User Menu -->
                    <div class="user-menu">
                        <form method="post" action="{{route('logout')}}">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>