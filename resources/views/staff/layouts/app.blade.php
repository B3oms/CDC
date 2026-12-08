<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPUP-CDC | @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/location-management.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.user-info {
    text-decoration: none;
    color: inherit;
    display: block;
    width: 100%;
    text-align: center;
    cursor: pointer;
}

.user-info:hover {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 8px;
}

.user-info .user-name {
    color: #fff;
}

.user-info .user-avatar {
    margin: 0 auto;
}

.admin-module-strip {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: stretch;
    gap: 0.65rem;
    padding: 0.75rem 1.5rem;
    background: #fff;
    flex: 0 0 auto;
    border-bottom: 1px solid #e5e7eb;
    overflow: visible;
}

.admin-module-card {
    flex: 1 1 0;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 0.65rem;
    min-width: 0;
    position: relative;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-top: 3px solid #1a3d1f;
    border-radius: 8px;
    padding: 0.7rem 0.9rem;
    text-decoration: none;
    color: #1a3d1f;
    box-shadow: none;
}

.admin-module-card:hover {
    background: #fff;
    border-color: #1a3d1f;
    border-top-color: #1a3d1f;
    color: #1a3d1f;
    z-index: 20;
}

.admin-module-card:hover .admin-module-title,
.admin-module-card:hover .admin-module-icon {
    color: #1a3d1f;
}

.admin-module-card.active {
    background: #1a3d1f;
    border-color: #1a3d1f;
    color: #fff;
}

.admin-module-card.active:hover {
    background: #1a3d1f;
    color: #fff;
}

.admin-module-card.active:hover .admin-module-title {
    color: #fff;
}

.admin-module-card::after {
    content: attr(data-tip);
    position: absolute;
    left: 50%;
    top: calc(100% + 8px);
    transform: translateX(-50%);
    width: max-content;
    max-width: 240px;
    padding: 0.45rem 0.65rem;
    background: #1a3d1f;
    color: #fff;
    font-size: 0.72rem;
    font-weight: 500;
    line-height: 1.35;
    text-align: center;
    border-radius: 6px;
    white-space: normal;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    z-index: 30;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
}

.admin-module-card:hover::after,
.admin-module-card:focus-visible::after {
    opacity: 1;
    visibility: visible;
}

.admin-module-icon {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #eaf3de;
    color: #1a3d1f;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.8rem;
    border: 1px solid #c8e6c9;
}

.admin-module-card.active .admin-module-icon {
    background: #fff;
    color: #1a3d1f;
    border-color: #fff;
}

.admin-module-title {
    font-size: 0.82rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    color: inherit;
    line-height: 1.2;
    white-space: nowrap;
}

@media (max-width: 1100px) {
    .admin-module-strip {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .admin-module-card {
        flex: 0 0 auto;
        padding: 0.65rem 0.85rem;
    }
}

@media (max-width: 768px) {
    .admin-module-strip {
        padding: 0.75rem 1rem;
    }
}

</style>
@stack('styles')
@include('partials.page-header-styles')
</head>
<body>

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="logo">
            @include('partials.brand-logo', ['href' => route('staff.dashboard')])
        </div>
        
        <nav>
            <x-back-button :history="true" class="btn-back--sidebar" />
            
            <a href="{{ route('staff.dashboard') }}"
                class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('staff.recommended.index') }}"
                class="{{ request()->routeIs('staff.recommended.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Recommended
            </a>
                        {{-- Debug: Current route is {{ request()->route()->getName() }} --}}
{{-- Debug: Relief monitor route match: {{ request()->routeIs('staff.relief.*') ? 'YES' : 'NO' }} --}}
{{-- Debug: Inventory route match: {{ request()->routeIs('staff.inventory.*') ? 'YES' : 'NO' }} --}}
        </nav>
        
        <!-- User Profile Section -->
        <div class="user-profile">
            @if(auth()->check())
            <a href="{{ route('staff.profile.show') }}" class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->first_name,0,1).substr(auth()->user()->last_name,0,1)) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <div class="user-role">{{ auth()->user()->role->name }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
            @else
            <div class="user-info">
                <div class="user-avatar">
                    G
                </div>
                <div class="user-details">
                    <div class="user-name">Guest User</div>
                    <div class="user-role">Not Authenticated</div>
                </div>
            </div>
            @endif
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <button class="sidebar-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="breadcrumb-nav">
                    @include('partials.top-breadcrumb')
                </div>
            </div>
            
            <div class="header-right">
                <!-- Notifications -->
                <div class="notifications">
                    <button class="notification-btn" onclick="toggleNotifications()">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge" id="notificationBadge" style="display: none;">0</span>
                    </button>
                    <div class="notification-dropdown" id="notificationDropdown">
                        <div class="notification-header">
                            <h4>Notifications</h4>
                            <button class="mark-all-read" onclick="markAllNotificationsRead()">Mark all as read</button>
                        </div>
                        <div class="notification-list" id="notificationList">
                            <div class="notification-loading">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p>Loading notifications...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <nav class="admin-module-strip" aria-label="Staff modules">
            <a href="{{ route('staff.beneficiaries.index') }}"
                class="admin-module-card {{ request()->routeIs('staff.beneficiaries.*') ? 'active' : '' }}"
                data-tip="Management and verification of registered beneficiaries."
                aria-label="Beneficiaries. Management and verification of registered beneficiaries.">
                <span class="admin-module-icon"><i class="fas fa-users"></i></span>
                <span class="admin-module-title">Beneficiaries</span>
            </a>
            <a href="{{ route('staff.inventory.index') }}"
                class="admin-module-card {{ request()->routeIs('staff.inventory.*') ? 'active' : '' }}"
                data-tip="Management of relief goods, quantities, and expiration dates."
                aria-label="Inventory. Management of relief goods, quantities, and expiration dates.">
                <span class="admin-module-icon"><i class="fas fa-boxes"></i></span>
                <span class="admin-module-title">Inventory</span>
            </a>
            <a href="{{ route('staff.relief.index') }}"
                class="admin-module-card {{ request()->routeIs('staff.relief.*') ? 'active' : '' }}"
                data-tip="Management of active and past relief distribution events."
                aria-label="Relief Events. Management of active and past relief distribution events.">
                <span class="admin-module-icon"><i class="fas fa-hands-helping"></i></span>
                <span class="admin-module-title">Relief Events</span>
            </a>
            <a href="{{ route('staff.calamities.index') }}"
                class="admin-module-card {{ request()->routeIs('staff.calamities.*') ? 'active' : '' }}"
                data-tip="Track and manage calamity events and assessments."
                aria-label="Calamity Assessment. Track and manage calamity events and assessments.">
                <span class="admin-module-icon"><i class="fas fa-exclamation-triangle"></i></span>
                <span class="admin-module-title">Calamity Assessment</span>
            </a>
            <a href="{{ route('staff.locations.index') }}"
                class="admin-module-card {{ request()->routeIs('staff.locations.*') || request()->routeIs('staff.staff.locations.*') ? 'active' : '' }}"
                data-tip="Submit requests for new municipalities and barangays."
                aria-label="Location Request. Submit requests for new municipalities and barangays.">
                <span class="admin-module-icon"><i class="fas fa-map-marker-alt"></i></span>
                <span class="admin-module-title">Location Request</span>
            </a>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>
</div>

@include('partials.pdf-export-scripts')
@stack('scripts')

<script>
// Reset sidebar scroll to top on page load
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar) {
        sidebar.scrollTop = 0;
    }
});

// Toggle Sidebar
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('collapsed');
    document.querySelector('.main-wrapper').classList.toggle('expanded');
}

// Toggle Notifications
function toggleNotifications() {
    const dropdown = document.getElementById('notificationDropdown');
    const isOpen = dropdown.classList.contains('show');
    
    if (!isOpen) {
        loadNotifications();
    }
    
    dropdown.classList.toggle('show');
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function closeDropdown(e) {
        if (!e.target.closest('.notifications')) {
            dropdown.classList.remove('show');
            document.removeEventListener('click', closeDropdown);
        }
    });
}

// Load real-time notifications
function loadNotifications() {
    const notificationList = document.getElementById('notificationList');
    
    fetch('{{ route("staff.dashboard.notifications") }}')
        .then(response => response.json())
        .then(data => {
            updateNotificationBadge(data.unread_count);
            displayNotifications(data.notifications);
        })
        .catch(error => {
            console.error('Error loading notifications:', error);
            notificationList.innerHTML = `
                <div class="notification-empty">
                    <i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                    <p style="color: #ef4444; margin: 0;">Error loading notifications</p>
                </div>
            `;
        });
}

// Display notifications in the dropdown
function displayNotifications(notifications) {
    const notificationList = document.getElementById('notificationList');
    
    if (notifications.length === 0) {
        notificationList.innerHTML = `
            <div class="notification-empty">
                <i class="fas fa-bell-slash" style="color: #888780; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p style="color: #888780; margin: 0;">No notifications</p>
            </div>
        `;
        return;
    }
    
    notificationList.innerHTML = notifications.map(notification => `
        <div class="notification-item ${notification.unread ? 'unread' : ''}" onclick="markNotificationRead('${notification.id}')">
            <a href="${notification.url}" style="text-decoration: none; color: inherit;">
                <div class="notification-icon">
                    <i class="${notification.icon}" style="color: ${notification.color};"></i>
                </div>
                <div class="notification-content">
                    <div class="notification-title">${notification.title}</div>
                    <div class="notification-text">${notification.text}</div>
                    <div class="notification-time">${notification.time}</div>
                </div>
            </a>
        </div>
    `).join('');
}

// Update notification badge
function updateNotificationBadge(count) {
    const badge = document.getElementById('notificationBadge');
    if (count > 0) {
        badge.textContent = count > 99 ? '99+' : count;
        badge.style.display = 'block';
    } else {
        badge.style.display = 'none';
    }
}

// Mark notification as read
function markNotificationRead(notificationId) {
    fetch(`{{ route('staff.dashboard.notifications.read', ':notificationId') }}`.replace(':notificationId', notificationId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationItem = document.querySelector(`[onclick*="${notificationId}"]`);
            if (notificationItem) {
                notificationItem.classList.remove('unread');
            }
            
            // Update badge count
            const badge = document.getElementById('notificationBadge');
            const currentCount = parseInt(badge.textContent) || 0;
            if (currentCount > 0) {
                updateNotificationBadge(currentCount - 1);
            }
        }
    })
    .catch(error => {
        console.error('Error marking notification as read:', error);
    });
}

// Mark all notifications as read
function markAllNotificationsRead() {
    fetch('{{ route("staff.dashboard.notifications.readAll") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const notificationItems = document.querySelectorAll('.notification-item.unread');
            notificationItems.forEach(item => {
                item.classList.remove('unread');
            });
            
            updateNotificationBadge(0);
        }
    })
    .catch(error => {
        console.error('Error marking all notifications as read:', error);
    });
}

// Initialize notification badge (could be loaded from backend)
// Back button functionality
function goBack() {
    if (window.history.length > 1) {
        window.history.back();
    } else {
        // If no history, go to dashboard
        window.location.href = '{{ route("staff.dashboard") }}';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Set initial notification count if needed
    const badge = document.getElementById('notificationBadge');
    // badge.style.display = 'inline-flex';
    // badge.textContent = '3';
});
</script>

</body>
</html>