<div x-data="notificationDropdown()" x-init="init()" class="notification-wrapper">
    <!-- Bell Button -->
    <button @click="toggle()" class="notification-btn" type="button">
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

    <!-- Backdrop Overlay - Closes dropdown when clicked -->
    <template x-if="open">
        <div class="notification-backdrop" @click="open = false"></div>
    </template>

    <!-- Dropdown -->
    <template x-if="open">
        <div class="notification-dropdown" @click.stop>
            <!-- Header -->
            <div class="notification-header">
                <h3>Notifications</h3>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span x-text="unreadCount" 
                          id="notification-count"
                          class="notification-count-badge"></span>
                    <button @click="markAllRead()" class="mark-all-btn" type="button">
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
                <a href="{{ route('admin.allnotification') }}" class="view-all-link">
                    View all notifications
                </a>
            </div>
        </div>
    </template>
</div>

<style>
/* ========== NOTIFICATION WRAPPER ========== */
.notification-wrapper {
    position: relative;
}

.notification-btn {
    position: relative;
    padding: 10px;
    border-radius: 10px;
    border: none;
    background: #f9fafb;
    cursor: pointer;
    transition: all 0.2s;
}

.notification-btn:hover {
    background: #f0fdfa;
}

.notification-btn svg {
    width: 22px;
    height: 22px;
    color: #4b5563;
    pointer-events: none;
}

.notification-badge {
    position: absolute;
    top: 4px;
    right: 4px;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    font-size: 11px;
    font-weight: 600;
    color: white;
    background: #ef4444;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ========== BACKDROP OVERLAY ========== */
.notification-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: transparent;
    z-index: 99;
    cursor: default;
}

/* ========== NOTIFICATION DROPDOWN ========== */
.notification-dropdown {
    position: absolute;
    right: 0;
    top: calc(100% + 8px);
    width: 380px;
    max-height: 460px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    border: 1px solid #e5e7eb;
    overflow: hidden;
    z-index: 100;
    animation: dropdownFadeIn 0.2s ease-out;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: scale(0.95) translateY(-10px);
    }
    to {
        opacity: 1;
        transform: scale(1) translateY(0);
    }
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid #f3f4f6;
}

.notification-header h3 {
    font-size: 15px;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

.notification-count-badge {
    background: #0d9488;
    color: white;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
}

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

/* ========== NOTIFICATION LIST ========== */
.notification-list {
    max-height: 350px;
    overflow-y: auto;
}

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

.notification-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    flex-shrink: 0;
}

.notification-dot {
    position: absolute;
    top: 18px;
    left: 12px;
    width: 8px;
    height: 8px;
    background: #0d9488;
    border-radius: 50%;
}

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

.notification-empty {
    padding: 40px 20px;
    text-align: center;
    color: #9ca3af;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 1rem;
    align-items: center;
}

.notification-empty svg {
    width: 48px;
    height: 48px;
    color: #d1d5db;
}

/* ========== NOTIFICATION FOOTER ========== */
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

/* ========== RESPONSIVE ========== */
@media (max-width: 640px) {
    .notification-dropdown {
        width: calc(100vw - 24px);
        right: -60px;
    }
}

/* ========== CUSTOM SCROLLBAR ========== */
.notification-list::-webkit-scrollbar {
    width: 6px;
}

.notification-list::-webkit-scrollbar-track {
    background: transparent;
}

.notification-list::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 3px;
}

.notification-list::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>

@auth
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
			
			  // skip if URL contains /admin/chat
    if (window.location.pathname.includes('/admin/chat')) return;
	
            try {
                const res = await fetch('{{ route("notificationstatus") }}');
                const data = await res.json();
                
                this.notifications = data.all_notifications ?? data ?? [];
                this.unreadCount = this.notifications.filter(n => !n.is_read).length;
                
                this.updateBadges();
            } catch (e) {
                console.error('Could not fetch notifications:', e);
            }
        },

        updateBadges() {
            const countEl = document.getElementById('notification-count');
            const badgeEl = document.getElementById('ntftcn-cnt');
            
            if (countEl) countEl.textContent = this.unreadCount;
            if (badgeEl) {
                badgeEl.textContent = this.unreadCount;
                badgeEl.style.display = this.unreadCount > 0 ? 'flex' : 'none';
            }
        },

        markAsRead(id) {
            fetch(`{{ url('adminarea/notification') }}/${id}`, {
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
                    const note = this.notifications.find(n => n.id === id);
                    if (note) note.is_read = true;
                    
                    this.unreadCount = this.notifications.filter(n => !n.is_read).length;
                    this.updateBadges();
                    
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                }
            })
            .catch(err => console.error('Error marking as read:', err));
        },

        markAllRead() {
            fetch(`{{ url('adminarea/notification/see-all') }}`, {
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
                    this.notifications.forEach(n => n.is_read = true);
                    this.unreadCount = 0;
                    this.updateBadges();
                }
            })
            .catch(err => console.error('Error marking all as read:', err));
        },

        startPolling() {
            this.pollingInterval = setInterval(() => {
                this.fetchNotifications();
            }, 30000);
        },

        stopPolling() {
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
            }
        },

        handleEscape(e) {
            if (e.key === 'Escape' && this.open) {
                this.open = false;
            }
        },

        init() {
            this.fetchNotifications();
            this.startPolling();

            // Escape key to close
            document.addEventListener('keydown', this.handleEscape.bind(this));

            window.addEventListener('beforeunload', () => {
                this.stopPolling();
            });
        }
    }
}
</script>
@endauth