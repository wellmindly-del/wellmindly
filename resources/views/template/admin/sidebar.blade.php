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
        <!-- ========== MAIN NAVIGATION ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Main Menu</div>
            
            <a href="{{route('admin.dashboard')}}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{route('admin.therapylist')}}" class="nav-item {{ request()->routeIs('admin.therapylist','add.threpist','admin.theraphistform') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span>Counsellor List</span>
            </a>

            <a href="{{route('admin.userlist')}}" class="nav-item {{ request()->routeIs('admin.userlist','add.customer','admin.customerform') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                </svg>
                <span>Customer List</span>
            </a>

            <a href="{{route('admin.calenderview')}}" class="nav-item {{ request()->routeIs('admin.calenderview') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Appointment List</span>
            </a>

            <a href="{{route('admin.university.requests')}}" class="nav-item {{ request()->routeIs('admin.university.requests') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <!-- University Building -->
                    <path d="M12 2L2 7h20L12 2z"></path>
                    <rect x="4" y="7" width="16" height="13"></rect>
                    <line x1="4" y1="20" x2="20" y2="20"></line>
                    <line x1="8" y1="7" x2="8" y2="20"></line>
                    <line x1="12" y1="7" x2="12" y2="20"></line>
                    <line x1="16" y1="7" x2="16" y2="20"></line>
                    <rect x="9" y="11" width="6" height="4"></rect>
                </svg>
                <span>University Requests</span>
            </a>

            <a href="{{route('admin.meeting.summaries')}}" class="nav-item {{ request()->routeIs('admin.meeting.summaries','admin.meeting.summary') ? 'active' : '' }}" style="display:none;">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
                <span>Meeting Summaries</span>
            </a>
        </div>

        <!-- ========== SERVICES (WITH SUBMENU) ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Services</div>

            <!-- Services Dropdown -->
            <div class="nav-dropdown">
                <button type="button" class="nav-item nav-dropdown-toggle {{ request()->routeIs('admin.servicelist','admin.serviceform.add','admin.servicearea.add','admin.servicearea.edit','admin.servicearea','admin.service.*','admin.servicearea.*') ? 'active' : '' }}" data-dropdown="dropdown-service">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                    </svg>
                    <span>Services</span>
                    <svg class="nav-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div id="dropdown-service" class="nav-submenu {{ request()->routeIs('admin.servicelist','admin.serviceform.add','admin.servicearea.add','admin.servicearea.edit','admin.servicearea','admin.service.*','admin.servicearea.*') ? 'open' : '' }}">
                    <a href="{{route('admin.servicelist')}}" class="nav-subitem {{ request()->routeIs('admin.servicelist','admin.serviceform.add','admin.service.*') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Service List</span>
                    </a>
                    <a href="{{route('admin.servicearea')}}" class="nav-subitem {{ request()->routeIs('admin.servicearea','admin.servicearea.add','admin.servicearea.edit','admin.servicearea.*') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Service Area</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ========== SETTINGS (WITH SUBMENU) ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Configuration</div>

            <!-- Settings Dropdown -->
            <div class="nav-dropdown">
                <button type="button" class="nav-item nav-dropdown-toggle {{ request()->routeIs('admin.smtp','admin.coupons','admin.settings','admin.coupon.usedBookings','admin.smtp.*','admin.coupons.*','admin.settings.*','admin.coupons.history') ? 'active' : '' }}" data-dropdown="dropdown-settings">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <span>Settings</span>
                    <svg class="nav-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div id="dropdown-settings" class="nav-submenu {{ request()->routeIs('admin.smtp','admin.coupons','admin.settings','admin.coupon.usedBookings','admin.smtp.*','admin.coupons.*','admin.settings.*','admin.coupons.history', 'admin.settings.stripe', 'whatsapp.index','mail.index') ? 'open' : '' }}">
                    <a href="{{route('admin.smtp')}}" class="nav-subitem {{ request()->routeIs('admin.smtp','admin.smtp.*') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>SMTP Settings</span>
                    </a>
                    <a href="{{route('admin.coupons')}}" class="nav-subitem {{ request()->routeIs('admin.coupons','admin.coupon.usedBookings','admin.coupons.history','admin.coupon.usedBookings.*') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Coupons</span>
                    </a>
                    <a href="{{route('admin.settings')}}" class="nav-subitem {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Admin Settings</span>
                    </a>
                    <a href="{{route('admin.settings.stripe')}}" class="nav-subitem {{ request()->routeIs('admin.settings.stripe') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Stripe Settings</span>
                    </a>
					<a href="{{route('mail.index')}}" class="nav-subitem {{ request()->routeIs('mail.index') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Mail Notifications</span>
                    </a>
					
					<a href="{{route('whatsapp.index')}}" class="nav-subitem {{ request()->routeIs('whatsapp.index') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Whatsapp Notifications</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ========== BUSINESS (WITH SUBMENU) ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Business</div>

            <!-- Business Dropdown -->
            <div class="nav-dropdown">
                <button type="button" class="nav-item nav-dropdown-toggle {{ request()->routeIs('admin.payment.*','admin.withdrawal.view','college.index','college.getting_started','college.edit','admin.subscriptions.index','subscription.edit','subscription.create','reports.subscription-usage','admin.subscription.details','subscription.used-students', 'admin.booking.transaction','admin.therapist.transactions') ? 'active' : '' }}" data-dropdown="dropdown-business">
                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                    </svg>
                    <span>Business</span>
                    <svg class="nav-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div id="dropdown-business" class="nav-submenu {{ request()->routeIs('admin.payment.*','admin.withdrawal.view','college.index','college.getting_started','college.edit','admin.subscriptions.index','subscription.edit','subscription.create','reports.subscription-usage','admin.subscription.details','subscription.used-students', 'admin.therapist.transactions','admin.booking.transaction') ? 'open' : '' }}">
                    <a href="{{route('admin.payment.requests')}}" class="nav-subitem {{ request()->routeIs('admin.payment.requests','admin.withdrawal.view') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Withdrawal Requests</span>
                    </a>
					
					<a href="{{route('admin.therapist.transactions')}}" class="nav-subitem {{ request()->routeIs('admin.therapist.transactions') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Counsellor Transctions</span>
                    </a>
					
                    <a href="{{route('admin.booking.transaction')}}" class="nav-subitem {{ request()->routeIs('admin.booking.transaction') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>Booking Transactions</span>
                    </a>
                    <a href="{{route('college.index')}}" class="nav-subitem {{ request()->routeIs('college.index','college.getting_started','college.edit','admin.subscriptions.index','subscription.edit','subscription.create','reports.subscription-usage','admin.subscription.details','subscription.used-students') ? 'active' : '' }}">
                        <span class="nav-subdot"></span>
                        <span>University</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- ========== MANAGEMENT ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Management</div>

            <a href="{{route('admin.bookings.index')}}" class="nav-item {{ request()->routeIs('admin.bookings','admin.bookings.details','admin.bookings.index') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Bookings</span>
            </a>

            <a href="{{route('chat.message.list')}}" class="nav-item {{ request()->routeIs('chat.message.list','chat.form','chat.view') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>Chat List</span>
            </a>

            <a href="{{route('announcements.index')}}" class="nav-item {{ request()->routeIs('announcements.index','announcements.create') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 11v2a2 2 0 0 0 2 2h2l5 4V5L7 9H5a2 2 0 0 0-2 2z"></path>
                    <path d="M14 9l6-2v10l-6-2"></path>
                </svg>
                <span>Announcements</span>
            </a>

            <a href="{{route('admin.contacts')}}" class="nav-item {{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                    <polyline points="22,6 12,13 2,6"></polyline>
                </svg>
                <span>Contact Messages</span>
            </a>

   <a href="{{route('admin.campaigns.index')}}" class="nav-item {{ request()->routeIs('admin.campaigns.index*') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
     viewBox="0 0 24 24" fill="none" stroke="currentColor" 
     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
    
    <!-- Megaphone body -->
    <path d="M3 11v2a2 2 0 0 0 2 2h1l4 3V6L6 9H5a2 2 0 0 0-2 2z"></path>
    
    <!-- Sound waves -->
    <path d="M14 9a3 3 0 0 1 0 6"></path>
    <path d="M17 7a6 6 0 0 1 0 10"></path>
</svg>
                <span>Campaigns</span>
            </a>
        </div>	
		
<div class="sidebar-section">
    <div class="sidebar-section-title">Blog Management</div>

    <div class="nav-dropdown">
        <button type="button"
            class="nav-item nav-dropdown-toggle {{ request()->routeIs('admin.blogs.*','admin.blog-categories.*') ? 'active' : '' }}"
            data-dropdown="dropdown-blog">
			                    <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                    </svg>

            <span>Blog</span>
			
			        <svg class="nav-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
        </button>

        <div id="dropdown-blog"
            class="nav-submenu {{ request()->routeIs('admin.blogs.*','admin.blog-categories.*') ? 'open' : '' }}">

            <a href="{{ route('admin.blogs.index') }}"
                class="nav-subitem {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
				 <span class="nav-subdot"></span>
                <span>Blog List</span>
            </a>

            <a href="{{ route('admin.blog-categories.index') }}"
                class="nav-subitem {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">
				 <span class="nav-subdot"></span>
                <span>Blog Category</span>
            </a>

        </div>
    </div>
</div>

        <!-- ========== CONTENT ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Content</div>

            <a href="{{route('admin.websitedetail')}}" class="nav-item {{ request()->routeIs('admin.websitedetail') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
                <span>Website Detail</span>
            </a>         
			
			<a href="{{route('admin.newsletter.subscribers')}}" class="nav-item {{ request()->routeIs('admin.newsletter.subscribers') ? 'active' : '' }}">
              <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
viewBox="0 0 24 24" fill="none" stroke="currentColor" 
stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
  <path d="M22 6l-10 7L2 6"></path>

</svg>
                <span>Subscribers</span>
            </a>        

			{{--<a href="{{route('admin.consent.index')}}" class="nav-item {{ request()->routeIs('admin.consent.index') ? 'active' : '' }}">
               <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    
                    <!-- Document shape -->
                    <path d="M6 2h9l5 5v15a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"></path>
                    
                    <!-- Folded corner -->
                    <polyline points="14 2 14 8 20 8"></polyline>
                    
                    <!-- Check mark -->
                    <polyline points="9 15 11 17 15 13"></polyline>
                </svg>

                <span>Consent Form</span>
            </a> --}}
        </div>

        <!-- ========== ACCOUNT ========== -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Account</div>

            <a href="{{route('admin.profile')}}" class="nav-item {{ request()->routeIs('admin.profile.edit','admin.profile') ? 'active' : '' }}">
                <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="5"></circle>
                    <path d="M20 21a8 8 0 1 0-16 0"></path>
                </svg>
                <span>My Profile</span>
            </a>
			
			  <a href="{{route('admin.chat.index')}}" class="nav-item {{ request()->routeIs('admin.chat.index') ? 'active' : '' }}">
              <svg class="nav-icon" xmlns="http://www.w3.org/2000/svg" 
				viewBox="0 0 24 24" fill="none" stroke="currentColor" 
				stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
				</svg>
                <span>User's Chats</span>
        <span id="adminChatBadge" class="msg-badge" style="display:none;">0</span>
            </a>
        </div>

    </div>
</aside>


		