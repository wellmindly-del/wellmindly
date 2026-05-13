<div x-data="notificationDropdown()" x-init="init()" class="notification-wrapper relative z-50">
    <!-- Bell Button -->
    <button @click.stop="toggle()" class="notification-btn">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
            <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
        </svg>
        <span x-show="unreadCount > 0"
            x-text="unreadCount" 
            class="notification-badge"
            id="ntftcn-cnt"></span>
    </button>

    <!-- Dropdown -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         @click.outside="open = false" 
         @click.stop
         class="notification-dropdown absolute right-0 mt-2 z-50">
        
        <!-- Header -->
        <div class="notification-header">
            <h3>Notifications</h3>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span x-text="unreadCount" 
                      id="notification-count"
                      class="notification-count-badge"></span>
                <button @click="markAllRead()" class="mark-all-btn">
                    Mark all read
                </button>
            </div>
        </div>

        <!-- Notification List -->
        <div class="notification-list">
            <template x-for="note in notifications.slice(0, 10)" :key="note.id">
                <div class="notification-item" 
                     :class="!note.is_read ? 'unread' : ''"
                     @click="markAsRead(note.id)">
                    
                    <!-- Profile Image -->
                    <img :src="note.image ?? 'https://dummyimage.com/40x40/0d9488/ffffff.jpg&text=N'"
                         alt="User"
                         class="notification-avatar">
                    
                    <!-- Unread Dot -->
                    <div x-show="!note.is_read" class="notification-dot"></div>
                    
                    <!-- Content -->
                    <div class="notification-content">
                        <p x-text="note.message"></p>
                        <span class="notification-time" x-text="note.created_at"></span>
                    </div>
                </div>
            </template>

            <!-- Empty State -->
            <template x-if="notifications.length === 0">
                <div class="notification-empty">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.5">
                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"></path>
                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"></path>
                    </svg>
                    <p>No notifications yet</p>
                </div>
            </template>
        </div>

        <!-- Footer -->
        <div class="notification-footer">
            <a href="{{ route('university.allnotifications') }}" class="view-all-link">
                View all notifications
            </a>
        </div>
    </div>
</div>

<style>
/* Notification Count Badge in Header */
.notification-count-badge {
    background: #0d9488;
    color: white;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
}

/* Mark All Read Button */
.mark-all-btn {
    background: none;
    border: none;
    color: #0d9488;
    font-size: 12px;
    font-weight: 500;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 6px;
    transition: all 0.2s;
}

.mark-all-btn:hover {
    background: #f0fdfa;
}

/* Notification Avatar */
.notification-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}

/* Notification Footer */
.notification-footer {
    padding: 12px 20px;
    border-top: 1px solid #f3f4f6;
    text-align: center;
}

.view-all-link {
    color: #0d9488;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
}

.view-all-link:hover {
    text-decoration: underline;
}

/* Notification Item */
.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 20px;
    border-bottom: 1px solid #f9fafb;
    transition: background 0.2s;
    cursor: pointer;
    position: relative;
}

.notification-item:hover {
    background: #f9fafb;
}

.notification-item.unread {
    background: #f0fdfa;
}

.notification-item.unread:hover {
    background: #e0f7f5;
}

/* Unread Dot */
.notification-dot {
    position: absolute;
    top: 18px;
    left: 12px;
    width: 8px;
    height: 8px;
    background: #0d9488;
    border-radius: 50%;
}

/* Notification Content */
.notification-content {
    flex: 1;
    min-width: 0;
}

.notification-content p {
    font-size: 13px;
    color: #374151;
    margin: 0 0 4px 0;
    line-height: 1.5;
    word-wrap: break-word;
}

.notification-time {
    font-size: 11px;
    color: #9ca3af;
}
</style>

<script>
function notificationDropdown() {
    return {
        open: false,
        notifications: [],
        unreadCount: {{ auth()->user()->unreadNotifications->count() ?? 0 }},
        pollingInterval: null,

        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.fetchNotifications();
            }
        },

        async fetchNotifications() {
            try {
                const res = await fetch('{{ route("notificationstatus") }}');
                const data = await res.json();
                
                this.notifications = data.all_notifications ?? data ?? [];
                this.unreadCount = this.notifications.filter(n => !n.is_read).length;
                
                // Update DOM badges
                this.updateBadges();
            } catch (e) {
                console.error('Could not fetch notifications:', e);
            }
        },

        updateBadges() {
            const countEl = document.getElementById('notification-count');
            const badgeEl = document.getElementById('ntftcn-cnt');
            
            if (countEl) countEl.textContent = this.unreadCount;
            if (badgeEl) badgeEl.textContent = this.unreadCount;
        },

        markAsRead(id) {
            fetch(`{{ url('customer/notification/read') }}/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update local state
                    const note = this.notifications.find(n => n.id === id);
                    if (note) note.is_read = true;
                    
                    this.unreadCount = this.notifications.filter(n => !n.is_read).length;
                    this.updateBadges();
                    
                    // Redirect if URL provided
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                }
            })
            .catch(err => console.error('Error marking as read:', err));
        },

        markAllRead() {
            fetch(`{{ url('customer/notification/read-all') }}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update all notifications to read
                    this.notifications.forEach(n => n.is_read = true);
                    this.unreadCount = 0;
                    this.updateBadges();
                }
            })
            .catch(err => console.error('Error marking all as read:', err));
        },

        startPolling() {
            // Poll every 30 seconds
            this.pollingInterval = setInterval(() => {
                this.fetchNotifications();
            }, 30000);
        },

        stopPolling() {
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
            }
        },

        init() {
            // Initial fetch
            this.fetchNotifications();
            
            // Start polling
            this.startPolling();
            
            // Clean up on page unload
            window.addEventListener('beforeunload', () => {
                this.stopPolling();
            });
        }
    }
}
</script>