<div x-data="notificationDropdown()" x-init="init()" class="notification-wrapper">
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

    <!-- Invisible Backdrop - Closes dropdown when clicked -->
    <div x-show="open" 
         @click="open = false" 
         style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; z-index: 40; background: transparent;"></div>

    <!-- Dropdown -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 transform scale-95"
         x-transition:enter-end="opacity-100 transform scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 transform scale-100"
         x-transition:leave-end="opacity-0 transform scale-95"
         @click.stop
         @keydown.escape.window="open = false"
         class="notification-dropdown"
         style="position: absolute; z-index: 50;">
        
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
            <a href="{{route('therapist.allnotification')}}" class="view-all-link">
                View all notifications
            </a>
        </div>
    </div>
</div>

<style>
.notification-wrapper {
    position: relative;
    display: inline-block;
}

.notification-btn {
    position: relative;
    padding: 8px;
    background: transparent;
    border: none;
    cursor: pointer;
    color: #6b7280;
    transition: color 0.2s;
}

.notification-btn:hover {
    color: #111827;
}

.notification-btn svg {
    width: 24px;
    height: 24px;
}

.notification-badge {
    position: absolute;
    top: 0;
    right: 0;
    min-width: 18px;
    height: 18px;
    padding: 0 5px;
    font-size: 11px;
    font-weight: 600;
    color: white;
    background-color: #ef4444;
    border-radius: 9999px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    width: 360px;
    max-height: 480px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    border: 1px solid #e5e7eb;
    overflow: hidden;
    margin-top: 8px;
    z-index: 50;
}

.notification-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
}

.notification-header h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
    color: #111827;
}

.notification-count-badge {
    background: #ef4444;
    color: white;
    font-size: 12px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 9999px;
}

.mark-all-btn {
    background: none;
    border: none;
    color: #0d9488;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    transition: background 0.2s;
}

.mark-all-btn:hover {
    background: #f0fdfa;
}

.notification-list {
    max-height: 350px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    cursor: pointer;
    transition: background 0.2s;
    position: relative;
    border-bottom: 1px solid #f3f4f6;
}

.notification-item:hover {
    background: #f9fafb;
}

.notification-item.unread {
    background: #f0fdfa;
}

.notification-item.unread:hover {
    background: #e6fffa;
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
    left: 8px;
    top: 50%;
    transform: translateY(-50%);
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
    margin: 0 0 4px 0;
    font-size: 14px;
    color: #374151;
    line-height: 1.4;
}

.notification-time {
    font-size: 12px;
    color: #9ca3af;
}

.notification-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    color: #9ca3af;
}

.notification-empty svg {
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
    opacity: 0.5;
}

.notification-empty p {
    margin: 0;
    font-size: 14px;
}

.notification-footer {
    padding: 12px 16px;
    border-top: 1px solid #e5e7eb;
    background: #f9fafb;
    text-align: center;
}

.view-all-link {
    color: #0d9488;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: color 0.2s;
}

.view-all-link:hover {
    color: #0f766e;
    text-decoration: underline;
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
            fetch(`{{ url('therapist/notification/read') }}/${id}`, {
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
            fetch(`{{ url('therapist/notification/read-all') }}`, {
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

        init() {
            this.fetchNotifications();
            this.startPolling();

            window.addEventListener('beforeunload', () => {
                this.stopPolling();
            });
        }
    }
}
</script>