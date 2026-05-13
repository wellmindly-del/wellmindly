<aside class="sidebar" id="sidebar">
    <div class="sidebar-content">
	
    <!-- Sticky View Website Button - Top -->
<div class="view-website-wrapper">
    <a href="/" target="_blank" class="view-website-btn">
        <div class="icon-wrap">
            🌐
        </div>
        <span class="text">View Website</span>

        <span class="arrow">↗</span>
    </a>
</div>

        <!-- Main Navigation -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main Menu</div>
            
            <a href="{{route('customer.dashboard')}}" class="nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{route('customer.account.settings')}}" class="nav-item {{ request()->routeIs('customer.account.settings') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="5"></circle>
                    <path d="M20 21a8 8 0 1 0-16 0"></path>
                </svg>
                <span>My Profile</span>
            </a>

            <a href="{{route('customer.calenderuser')}}" class="nav-item {{ request()->routeIs('customer.calenderuser') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Calendar</span>
            </a>
        </div>
 
        <!-- Bookings & Subscriptions -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Services</div>

            <a href="{{route('customer.bookings.index')}}" class="nav-item {{ request()->routeIs('customer.bookings.index','cook.booking.details') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8z"></path>
                    <path d="M3 6V4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2"></path>
                </svg>
                <span>My Bookings</span>
            </a>

            <a href="{{route('customer.transactions.index')}}" class="nav-item {{ request()->routeIs('customer.transactions.index','customer.transaction.details') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                    <line x1="1" y1="10" x2="23" y2="10"></line>
                </svg>
                <span>Transactions</span>
            </a>

            @if(auth()->user()->userDetail && auth()->user()->userDetail->is_student)
            <a href="{{route('subscriptions.index')}}" class="nav-item {{ request()->routeIs('subscriptions.index','customer.subscriptions.view') ? 'active' : '' }}">
               <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                    <line x1="2" y1="10" x2="22" y2="10"></line>
                    <path d="M12 15h.01"></path>
                    <path d="M16 15h2"></path>
                </svg>
                <span>My Subscriptions</span>
            </a>
            @endif
        </div>

        <!-- Communication -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Communication</div>

            <a href="{{route('customer.announcements.index')}}" class="nav-item {{ request()->routeIs('customer.announcements.index') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m3 11 18-5v12L3 13v-2z"></path>
                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                </svg>
                <span>Announcements</span>  
            </a>

             <a href="{{route('chat.index')}}" class="nav-item {{ request()->routeIs('chat.index') ? 'active' : '' }}">
              <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
                viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    
                    <!-- Chat bubble -->
                    <path d="M21 15a4 4 0 0 1-4 4H7l-4 4V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
                    
                    <!-- Message lines -->
                    <line x1="8" y1="9" x2="16" y2="9"></line>
                    <line x1="8" y1="13" x2="14" y2="13"></line>

                </svg>
                 <span class="menu-text">Messaging</span>
    <span id="navChatUnreadBadge" class="msg-badge">0</span>
            </a>
        </div>
    </div>
</aside>
