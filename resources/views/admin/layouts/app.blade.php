<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SPUP-CDC | @yield('title', 'Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="{{ (auth()->user()->role->name ?? '') === 'Admin' ? 'role-admin' : '' }}">
@php $role = auth()->user()->role->name; @endphp

<div class="wrapper">
    <!-- Sidebar -->
    <aside class="sidebar">
        @if($role === 'Admin')
            <div class="sidebar-admin-head">
                @include('partials.brand-logo', ['href' => route('admin.dashboard')])
                <a href="{{ route('admin.profile') }}" class="sidebar-admin-avatar" title="Admin profile">
                    <span>{{ strtoupper(substr(auth()->user()->first_name,0,1).substr(auth()->user()->last_name,0,1)) }}</span>
                </a>
                <div class="sidebar-admin-label">ADMIN</div>
                <div class="sidebar-admin-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
            </div>
        @else
        <div class="logo">
            @include('partials.brand-logo', ['href' => $role === 'Barangay Partner' ? route('barangay.dashboard') : ($role === 'Staff' ? route('staff.dashboard') : route('admin.dashboard'))])
        </div>
        @endif
        
        <nav>
            @if($role === 'Barangay Partner')
                <a href="{{ route('barangay.dashboard') }}"
                    class="{{ request()->routeIs('barangay.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('barangay.recommendations.index') }}"
                    class="{{ request()->routeIs('barangay.recommendations.*') ? 'active' : '' }}">
                    <i class="fas fa-hand-point-up"></i> Recommend
                </a>
                <a href="{{ route('barangay.households.index') }}"
                    class="{{ request()->routeIs('barangay.households.*') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Households
                </a>
                <a href="{{ route('barangay.beneficiaries.index') }}"
                    class="{{ request()->routeIs('barangay.beneficiaries.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Beneficiaries
                </a>
                <a href="{{ route('barangay.relief-events.index') }}"
                    class="{{ request()->routeIs('barangay.relief-events.*') ? 'active' : '' }}">
                    <i class="fas fa-hands-helping"></i> Relief Events
                </a>

            @elseif($role === 'Staff')
                <a href="{{ route('staff.dashboard') }}"
                    class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>

                <a href="{{ route('staff.recommended.index') }}"
                    class="{{ request()->routeIs('staff.recommended.*') ? 'active' : '' }}">
                    <i class="fas fa-star"></i> Recommended
                </a>

            @elseif($role === 'Admin')
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('admin.locations.index') }}"
                    class="{{ request()->routeIs('admin.locations.*') || request()->routeIs('admin.location-requests.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marker-alt"></i> Location
                </a>
            @endif
        </nav>
        
        <!-- User Profile Section -->
        <div class="user-profile {{ $role === 'Admin' ? 'user-profile--admin' : '' }}">
            @if($role !== 'Admin')
            <a href="{{ $role === 'Barangay Partner' ? route('barangay.profile.show') : '/admin/profile' }}" class="profile-circle">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->first_name,0,1).substr(auth()->user()->last_name,0,1)) }}
                </div>
            </a>
            <div class="user-details">
                <div class="user-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                <div class="user-role">{{ auth()->user()->role->name ?? 'Admin' }}</div>
            </div>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Log out
                </button>
            </form>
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
                
                <!-- Quick Actions - Limited Options -->
                @if($canCreateItems && $role !== 'Admin')
                <div class="quick-actions">
                    <button class="quick-action-btn" onclick="toggleQuickActions()">
                        <i class="fas fa-plus"></i>
                    </button>
                    <div class="quick-actions-dropdown" id="quickActionsDropdown">
                        @if(Route::has('admin.relief.create'))
                        <a href="{{ route('admin.relief.create') }}" class="quick-action-item">
                            <i class="fas fa-hand-holding-heart"></i> Relief Monitor
                        </a>
                        @endif
                        @if(Route::has('admin.calamity.create'))
                        <a href="{{ route('admin.calamity.create') }}" class="quick-action-item">
                            <i class="fas fa-bolt"></i> Calamity Assessment
                        </a>
                        @endif
                        @if(Route::has('admin.staff.create'))
                        <a href="{{ route('admin.staff.create') }}" class="quick-action-item">
                            <i class="fas fa-user-tie"></i> Staff
                        </a>
                        @endif
                        @if(Route::has('admin.inventory.category.create'))
                        <a href="{{ route('admin.inventory.category.create') }}" class="quick-action-item">
                            <i class="fas fa-box"></i> Inventory
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </header>

        @if($role === 'Admin')
        <nav class="admin-module-strip" aria-label="Admin modules">
            <a href="{{ route('admin.staff.index') }}"
                class="admin-module-card {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}"
                data-tip="Staff account and personnel management."
                aria-label="Staff. Staff account and personnel management.">
                <span class="admin-module-icon"><i class="fas fa-user-tie"></i></span>
                <span class="admin-module-title">Staff</span>
            </a>
            <a href="{{ route('admin.inventory.index') }}"
                class="admin-module-card {{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}"
                data-tip="Management of relief goods, quantities, and expiration dates."
                aria-label="Inventory. Management of relief goods, quantities, and expiration dates.">
                <span class="admin-module-icon"><i class="fas fa-boxes"></i></span>
                <span class="admin-module-title">Inventory</span>
            </a>
            <a href="{{ route('admin.relief.index') }}"
                class="admin-module-card {{ request()->routeIs('admin.relief.*') ? 'active' : '' }}"
                data-tip="Management of active and past relief distribution events."
                aria-label="Relief Event. Management of active and past relief distribution events.">
                <span class="admin-module-icon"><i class="fas fa-hands-helping"></i></span>
                <span class="admin-module-title">Relief Event</span>
            </a>
            <a href="{{ route('admin.beneficiaries.index') }}"
                class="admin-module-card {{ request()->routeIs('admin.beneficiaries.*') ? 'active' : '' }}"
                data-tip="Management and verification of registered beneficiaries."
                aria-label="Beneficiaries. Management and verification of registered beneficiaries.">
                <span class="admin-module-icon"><i class="fas fa-users"></i></span>
                <span class="admin-module-title">Beneficiaries</span>
            </a>
        </nav>
        @endif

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
        loadNotifications(false);
    }
    
    dropdown.classList.toggle('show');
    
    // Close when clicking outside
    document.addEventListener('click', function closeNotifications(e) {
        if (!e.target.closest('.notifications')) {
            dropdown.classList.remove('show');
            document.removeEventListener('click', closeNotifications);
        }
    });
}

@php
    $notifRole = auth()->user()->role->name ?? 'Admin';
    $notifIndexUrl  = $notifRole === 'Barangay Partner' ? route('barangay.notifications.index')   : route('admin.notifications.index');
    $notifReadUrl   = $notifRole === 'Barangay Partner' ? route('barangay.notifications.read', ':id') : route('admin.notifications.read', ':id');
    $notifReadAllUrl= $notifRole === 'Barangay Partner' ? route('barangay.notifications.readAll') : route('admin.notifications.readAll');
@endphp

// Load notifications (shows spinner only when dropdown is open)
function loadNotifications(silent = false) {
    const notificationList = document.getElementById('notificationList');
    
    if (!silent) {
        notificationList.innerHTML = `
            <div class="notification-loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Loading notifications...</p>
            </div>
        `;
    }

    fetch('{{ $notifIndexUrl }}')
        .then(response => response.json())
        .then(data => {
            const prevCount = parseInt(document.getElementById('notificationBadge').textContent) || 0;
            updateNotificationBadge(data.unread_count);
            if (!silent || document.getElementById('notificationDropdown').classList.contains('show')) {
                displayNotifications(data.notifications);
            }
            if (silent && data.unread_count > prevCount) {
                animateBell();
            }
        })
        .catch(error => {
            if (!silent) {
                console.error('Error loading notifications:', error);
                notificationList.innerHTML = `
                    <div class="notification-empty">
                        <i class="fas fa-exclamation-triangle" style="color: #ef4444; font-size: 2rem; margin-bottom: 0.5rem;"></i>
                        <p style="color: #ef4444; margin: 0;">Error loading notifications</p>
                    </div>
                `;
            }
        });
}

// Animate bell when new notification arrives
function animateBell() {
    const btn = document.querySelector('.notification-btn');
    btn.classList.add('bell-ring');
    setTimeout(() => btn.classList.remove('bell-ring'), 1000);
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
    fetch(`{{ $notifReadUrl }}`.replace(':id', notificationId), {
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
    fetch('{{ $notifReadAllUrl }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const unreadItems = document.querySelectorAll('.notification-item.unread');
            unreadItems.forEach(item => {
                item.classList.remove('unread');
            });
            
            updateNotificationBadge(0);
        }
    })
    .catch(error => {
        console.error('Error marking all notifications as read:', error);
    });
}

// Load badge count immediately on page load
document.addEventListener('DOMContentLoaded', () => loadNotifications(true));

// Poll silently every 10 seconds
setInterval(() => loadNotifications(true), 10000);


// Toggle Quick Actions
function toggleQuickActions() {
    const dropdown = document.getElementById('quickActionsDropdown');
    dropdown.classList.toggle('show');
    
    // Close when clicking outside
    document.addEventListener('click', function closeQuickActions(e) {
        if (!e.target.closest('.quick-actions')) {
            dropdown.classList.remove('show');
            document.removeEventListener('click', closeQuickActions);
        }
    });
}


// Mark notifications as read
document.querySelector('.mark-all-read')?.addEventListener('click', function() {
    markAllNotificationsRead();
});
</script>

<style>
/* ── Admin chrome (sidebar profile + top modules) ── */
.role-admin .sidebar {
    padding-top: 1.25rem;
}

.sidebar-admin-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
}

.sidebar-admin-head .brand-logo-link {
    width: 100%;
    margin-bottom: 0.9rem;
}

.sidebar-admin-avatar {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: #eaf3de;
    color: #1a3d1f;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.25rem;
    text-decoration: none;
    border: 2px solid #c8e6c9;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
}

.sidebar-admin-avatar:hover {
    background: #fff;
    color: #1a3d1f;
}

.sidebar-admin-label {
    margin-top: 0.75rem;
    font-size: 0.8rem;
    font-weight: 800;
    letter-spacing: 0.16em;
    color: #fff;
}

.sidebar-admin-name {
    margin-top: 0.2rem;
    font-size: 0.75rem;
    color: #9fe1cb;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.user-profile--admin {
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    padding-top: 1rem;
}

.top-module-nav {
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: center;
    gap: 0;
    flex: 0 1 auto;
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
    font-size: 0.88rem;
    font-weight: 700;
    letter-spacing: 0.01em;
    text-transform: none;
    color: inherit;
    line-height: 1.2;
    white-space: nowrap;
}

.top-module-nav a {
    display: inline-flex;
    align-items: center;
    padding: 0.45rem 0.9rem;
    border-radius: 8px;
    color: #374151;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 600;
    border: 1px solid transparent;
    white-space: nowrap;
    flex-shrink: 0;
}

.top-module-nav a + a::before {
    content: "|";
    margin-right: 0.85rem;
    color: #d1d5db;
    font-weight: 400;
    pointer-events: none;
}

.top-module-nav a:hover {
    background: #eaf3de;
    color: #1a3d1f;
}

.top-module-nav a.active {
    background: #1a3d1f;
    color: #fff;
}

.header-profile {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
}

.header-profile-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #1a3d1f;
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    font-weight: 700;
    border: 1px solid #145222;
}

.header-profile:hover .header-profile-avatar {
    background: #27500a;
}

.role-admin .header-left {
    flex: 1;
    min-width: 0;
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
        overflow-x: auto;
        padding: 0.75rem 1rem;
        -webkit-overflow-scrolling: touch;
    }

    .admin-module-card {
        flex: 0 0 220px;
    }
}

/* Notification Loading State */
.notification-loading {
    text-align: center;
    padding: 2rem 1rem;
    color: #6b7280;
}

.notification-loading i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
    display: block;
    color: #3b82f6;
}

.notification-loading p {
    margin: 0;
    font-size: 0.875rem;
}

@keyframes bell-ring {
    0%   { transform: rotate(0);    }
    15%  { transform: rotate(15deg); }
    30%  { transform: rotate(-13deg); }
    45%  { transform: rotate(11deg); }
    60%  { transform: rotate(-9deg); }
    75%  { transform: rotate(7deg); }
    100% { transform: rotate(0);    }
}
.notification-btn.bell-ring i {
    animation: bell-ring 0.6s ease;
    display: inline-block;
}

/* Notification unread — uses design-system brand colors */
.notification-item.unread {
    background: var(--color-accent-soft, #eaf3de);
    border-left: 3px solid var(--color-primary, #1a3d1f);
}

.notification-item.unread:hover {
    background: #dcefc8;
}

/* Profile Circle Styling */
.profile-circle {
    display: block;
    text-decoration: none;
    margin-bottom: 1.5rem;
    width: 100%;
    text-align: center;
    transition: transform 0.2s ease;
}

.profile-circle:hover {
    transform: scale(1.05);
}

.profile-circle .user-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f8fafc, #e2e8f0);
    color: #475569;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 1.1rem;
    margin: 0 auto;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.profile-circle .user-avatar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(245, 195, 0, 0.1), rgba(245, 195, 0, 0.05));
    opacity: 0;
    transition: opacity 0.2s ease;
}

.profile-circle:hover .user-avatar::before {
    opacity: 1;
}

.profile-circle:hover .user-avatar {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}
</style>

@stack('styles')
@include('partials.page-header-styles')

</body>
</html>