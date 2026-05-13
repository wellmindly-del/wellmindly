        <aside class="sidebar" id="sidebar">
            <div class="sidebar-content">
			    <!-- Sticky View Website Button - Top -->
<div class="view-website-wrapper">
    <a href="/" target="_blank" class="view-website-btn">
        <div class="icon-wrap">
            🌐
        </div>
        <span class="text">View Wellmindly</span>

        <span class="arrow">↗</span>
    </a>
</div>
                <!-- Main Navigation -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Main Menu</div>
                    
                    <a href="{{route('therapist.dashboard')}}" class="nav-item {{ request()->routeIs('therapist.dashboard') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{route('therapist.edit.profile')}}" class="nav-item {{ request()->routeIs('therapist.edit.profile') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="5"></circle>
                            <path d="M20 21a8 8 0 1 0-16 0"></path>
                        </svg>
                        <span>My Profile</span>
                    </a>
                </div>

                <!-- Services & Schedule -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Services & Schedule</div>

                    <a href="{{route('therapist.servicelist')}}" class="nav-item {{ (request()->routeIs('therapist.servicelist')||request()->routeIs('therapist.addservice')||request()->routeIs('therapist.editservice')) ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8z"></path>
                            <path d="M3 6V4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2"></path>
                            <circle cx="12" cy="13" r="2"></circle>
                        </svg>
                        <span>Services</span>
                    </a>

                    <a href="{{route('therapist.calender')}}" class="nav-item {{ request()->routeIs('therapist.calender') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Calendar</span>
                    </a>

                    <a href="{{route('therapist.available.schedule')}}" class="nav-item {{ request()->routeIs('therapist.available.schedule') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span>Availability</span>
                    </a>
                </div>

                <!-- Bookings & Payments -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Bookings & Payments</div>

                    <a href="{{route('therapist.bookings.index')}}" class="nav-item {{ request()->routeIs('therapist.bookings.index','booking.details','therapist.booking.details') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                        </svg>
                        <span>My Bookings</span>
                    </a>

                    <a href="{{route('therapist.withdrawalRequests')}}" class="nav-item {{ request()->routeIs('therapist.withdrawalRequests','therapist.formWithdrawalRequest','therapist.withdrawal.view') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 7H3a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h18a1 1 0 0 0 1-1V8a1 1 0 0 0-1-1z"/>
                            <path d="M16 12h2"/>
                            <path d="M12 3v8"/>
                            <path d="M9 8l3 3 3-3"/>
                        </svg>
                        <span>Withdrawal Requests</span>
                    </a> 
					
					<a href="{{route('therapist.earnings')}}" class="nav-item {{ request()->routeIs('therapist.earnings') ? 'active' : '' }}">
					<svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
						 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" 
							  d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2m0-4h4m0 0v4m0-4l-4 4"/>
					</svg>

                        <span>Wallets</span>
                    </a>
                </div>
            </div>
        </aside>