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
                    
                    <a href="{{route('university.dashboard')}}" class="nav-item {{ request()->routeIs('university.dashboard') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{route('college.profile')}}" class="nav-item {{ request()->routeIs('college.profile') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="5"></circle>
                            <path d="M20 21a8 8 0 1 0-16 0"></path>
                        </svg>
                        <span>My Profile</span>
                    </a>
                </div>

                <!-- Management -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Management</div>

                    <a href="{{route('university.subscriptions.index')}}" class="nav-item {{ request()->routeIs('university.subscriptions.index','university.subscriptions.view','university.subscription.details') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8z"></path>
                            <path d="M3 6V4a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2"></path>
                            <circle cx="12" cy="13" r="2"></circle>
                        </svg>
                        <span>Subscriptions</span>
                    </a>

                    <a href="{{route('college.students.index')}}" class="nav-item {{ request()->routeIs('college.students.index','add.student') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>Students</span>
                    </a>

                    <a href="{{route('university.bookings')}}" class="nav-item {{ request()->routeIs('university.bookings') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                            <path d="M8 14h.01"></path>
                            <path d="M12 14h.01"></path>
                            <path d="M16 14h.01"></path>
                            <path d="M8 18h.01"></path>
                            <path d="M12 18h.01"></path>
                            <path d="M16 18h.01"></path>
                        </svg>
                        <span>Bookings</span>
                    </a>
                </div>

                <!-- Communication -->
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Communication</div>

                    <a href="{{ route('university.announcements.index') }}" class="nav-item {{ request()->routeIs('university.announcements.index','university.announcements.create','university.announcements.edit') ? 'active' : '' }}">
                        <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 11 18-5v12L3 13v-2z"></path>
                            <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                        </svg>
                        <span>Announcements</span>
                    </a>
                </div>
            </div>
        </aside>