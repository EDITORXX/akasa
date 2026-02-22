<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Akasa Group')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            @php
                // Load colors from database or use defaults
                $colors = cache()->remember('color_settings', 3600, function() {
                    try {
                        return \App\Models\ColorSetting::getAllAsArray();
                    } catch (\Exception $e) {
                        return [];
                    }
                });
                
                $primaryColor = $colors['primary_color'] ?? '#D22027';
                $primaryHoverColor = $colors['primary_hover_color'] ?? '#E43A3E';
                $headerTextColor = $colors['header_text_color'] ?? '#FFFFFF';
                $headerBgColor = $colors['header_background_color'] ?? '#D22027';
                $linkColor = $colors['link_color'] ?? '#D22027';
                $linkHoverColor = $colors['link_hover_color'] ?? '#B01D23';
                $buttonPrimaryColor = $colors['button_primary_color'] ?? '#D22027';
                $buttonPrimaryHoverColor = $colors['button_primary_hover_color'] ?? '#E43A3E';
                $textColor = $colors['text_color'] ?? '#333333';
                $backgroundColor = $colors['background_color'] ?? '#FFFFFF';
            @endphp
            --primary-color: {{ $primaryColor }};
            --primary-hover: {{ $primaryHoverColor }};
            --header-text-color: {{ $headerTextColor }};
            --header-bg-color: {{ $headerBgColor }};
            --link-color: {{ $linkColor }};
            --link-hover-color: {{ $linkHoverColor }};
            --button-primary-color: {{ $buttonPrimaryColor }};
            --button-primary-hover-color: {{ $buttonPrimaryHoverColor }};
            --text-color: {{ $textColor }};
            --background-color: {{ $backgroundColor }};
            --bg-gradient: linear-gradient(135deg, #F2F2F2 0%, #ffffff 25%, #F2F2F2 50%, #ffffff 75%, #F2F2F2 100%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-gradient);
            background-attachment: fixed;
            min-height: 100vh;
            transition: background 0.3s ease, color 0.3s ease;
            overflow-x: hidden;
            max-width: 100%;
        }

        html {
            overflow-x: hidden;
            max-width: 100%;
        }

        body.dark-mode {
            background: #1a1a1a !important;
            color: #ffffff;
        }

        .navbar {
            background: var(--header-bg-color) !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand {
            color: var(--header-text-color) !important;
            font-weight: 600;
        }

        .nav-link {
            color: var(--header-text-color) !important;
            font-weight: 500;
        }

        .nav-link:hover {
            color: var(--header-text-color) !important;
            opacity: 0.9;
        }
        
        .dropdown-toggle {
            color: var(--header-text-color) !important;
        }
        
        .dropdown-toggle::after {
            border-top-color: var(--header-text-color) !important;
        }
        
        .navbar-nav .nav-link,
        .navbar-nav .dropdown-toggle {
            color: var(--header-text-color) !important;
        }
        
        .navbar-nav .nav-link:hover,
        .navbar-nav .dropdown-toggle:hover {
            color: var(--header-text-color) !important;
            opacity: 0.9;
        }
        
        .navbar .nav-link.active,
        .navbar .nav-link:focus {
            color: var(--header-text-color) !important;
        }

        .btn-primary {
            background-color: var(--button-primary-color) !important;
            border-color: var(--button-primary-color) !important;
        }

        .btn-primary:hover {
            background-color: var(--button-primary-hover-color) !important;
            border-color: var(--button-primary-hover-color) !important;
        }
        
        a {
            color: var(--link-color);
        }
        
        a:hover {
            color: var(--link-hover-color);
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border: none;
        }

        .alert {
            border-radius: 8px;
        }

        .table {
            background: white;
        }

        .table thead {
            background-color: #f8f9fa;
        }

        footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            margin-top: 50px;
            position: relative;
            z-index: 1;
        }

        main {
            overflow-x: hidden;
            position: relative;
        }

        /* Global Dark Mode Toggle in Header */
        .dark-mode-toggle-header .form-check-input {
            width: 45px;
            height: 22px;
            cursor: pointer;
            margin-top: 0;
        }

        .dark-mode-toggle-header .form-check-input:checked {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        /* Global Dark Mode Styles */
        body.dark-mode {
            background: #1a1a1a !important;
            color: #ffffff !important;
        }

        body.dark-mode .card {
            background: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .card-body {
            background: #2d2d2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .card-header {
            background: #1f1f1f !important;
            border-bottom-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .table {
            background: #2d2d2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .table thead {
            background-color: #1f1f1f !important;
            color: #ffffff !important;
        }

        body.dark-mode .table thead th {
            background-color: #1f1f1f !important;
            color: #ffffff !important;
            border-color: #404040 !important;
        }

        body.dark-mode .table tbody {
            background: #2d2d2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .table tbody tr {
            background: #2d2d2d !important;
            color: #ffffff !important;
            border-color: #404040 !important;
        }

        body.dark-mode .table tbody td {
            background: #2d2d2d !important;
            color: #ffffff !important;
            border-color: #404040 !important;
        }

        body.dark-mode .table-hover tbody tr:hover {
            background: #353535 !important;
            color: #ffffff !important;
        }

        body.dark-mode .form-control,
        body.dark-mode .form-select,
        body.dark-mode .form-control:focus,
        body.dark-mode .form-select:focus {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .form-control::placeholder,
        body.dark-mode .form-select::placeholder {
            color: #aaa !important;
        }

        body.dark-mode .modal-content {
            background: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .modal-header {
            border-bottom-color: #404040 !important;
            background: #1f1f1f !important;
            color: #ffffff !important;
        }

        body.dark-mode .modal-title {
            color: #ffffff !important;
        }

        body.dark-mode .modal-body {
            background: #2d2d2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .modal-footer {
            border-top-color: #404040 !important;
            background: #1f1f1f !important;
            color: #ffffff !important;
        }

        body.dark-mode .dropdown-menu {
            background: #2d2d2d !important;
            border-color: #404040 !important;
        }

        body.dark-mode .dropdown-item {
            color: #ffffff !important;
        }

        body.dark-mode .dropdown-item:hover,
        body.dark-mode .dropdown-item:focus {
            background: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .dropdown-header {
            color: #aaa !important;
        }

        body.dark-mode .dropdown-divider {
            border-color: #404040 !important;
        }

        body.dark-mode .alert {
            background: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .alert-success {
            background: #1e4a1e !important;
            border-color: #2d5a2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .alert-danger {
            background: #4a1e1e !important;
            border-color: #5a2d2d !important;
            color: #ffffff !important;
        }

        body.dark-mode .alert-info {
            background: #1e3a4a !important;
            border-color: #2d4a5a !important;
            color: #ffffff !important;
        }

        body.dark-mode footer {
            background-color: #1a1a1a !important;
            color: #ffffff !important;
        }

        body.dark-mode footer p {
            color: #ffffff !important;
        }

        body.dark-mode .text-muted {
            color: #aaa !important;
        }

        body.dark-mode h1, 
        body.dark-mode h2, 
        body.dark-mode h3, 
        body.dark-mode h4, 
        body.dark-mode h5, 
        body.dark-mode h6 {
            color: #ffffff !important;
        }

        body.dark-mode p, 
        body.dark-mode span, 
        body.dark-mode div, 
        body.dark-mode label {
            color: #ffffff !important;
        }

        body.dark-mode small {
            color: #aaa !important;
        }

        body.dark-mode .btn-secondary {
            background-color: #404040 !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-secondary:hover {
            background-color: #505050 !important;
            border-color: #505050 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-primary {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-primary:hover {
            background-color: #c82333 !important;
            border-color: #bd2130 !important;
            color: #ffffff !important;
        }

        body.dark-mode .badge {
            color: #ffffff !important;
        }

        body.dark-mode .pagination {
            color: #ffffff !important;
        }

        body.dark-mode .page-link {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .page-link:hover {
            background-color: #404040 !important;
            border-color: #505050 !important;
            color: #ffffff !important;
        }

        body.dark-mode .page-item.active .page-link {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
        }

        body.dark-mode .list-group-item {
            background-color: #2d2d2d !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .input-group-text {
            background-color: #1f1f1f !important;
            border-color: #404040 !important;
            color: #ffffff !important;
        }

        body.dark-mode .form-label {
            color: #ffffff !important;
        }

        body.dark-mode .invalid-feedback {
            color: #ff6b6b !important;
        }

        body.dark-mode .valid-feedback {
            color: #51cf66 !important;
        }

        /* Additional Dark Mode Styles for Admin Panel */
        body.dark-mode .container-fluid {
            color: #ffffff !important;
        }

        body.dark-mode .row {
            color: #ffffff !important;
        }

        body.dark-mode .col-12,
        body.dark-mode .col-md-6,
        body.dark-mode .col-md-4,
        body.dark-mode .col-md-3 {
            color: #ffffff !important;
        }

        body.dark-mode .d-flex {
            color: #ffffff !important;
        }

        body.dark-mode .btn-group {
            color: #ffffff !important;
        }

        body.dark-mode .btn-sm {
            color: #ffffff !important;
        }

        body.dark-mode .btn-danger {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-danger:hover {
            background-color: #c82333 !important;
            border-color: #bd2130 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-success {
            background-color: #28a745 !important;
            border-color: #28a745 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-success:hover {
            background-color: #218838 !important;
            border-color: #1e7e34 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-warning {
            background-color: #ffc107 !important;
            border-color: #ffc107 !important;
            color: #000000 !important;
        }

        body.dark-mode .btn-warning:hover {
            background-color: #e0a800 !important;
            border-color: #d39e00 !important;
            color: #000000 !important;
        }

        body.dark-mode .btn-info {
            background-color: #17a2b8 !important;
            border-color: #17a2b8 !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-info:hover {
            background-color: #138496 !important;
            border-color: #117a8b !important;
            color: #ffffff !important;
        }

        body.dark-mode .btn-outline-primary {
            border-color: #dc3545 !important;
            color: #dc3545 !important;
        }

        body.dark-mode .btn-outline-primary:hover {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #ffffff !important;
        }

        body.dark-mode .table-responsive {
            background: #2d2d2d !important;
        }

        body.dark-mode .badge {
            color: #ffffff !important;
        }

        body.dark-mode .badge.bg-primary {
            background-color: #dc3545 !important;
            color: #ffffff !important;
        }

        body.dark-mode .badge.bg-success {
            background-color: #28a745 !important;
            color: #ffffff !important;
        }

        body.dark-mode .badge.bg-secondary {
            background-color: #6c757d !important;
            color: #ffffff !important;
        }

        body.dark-mode .badge.bg-info {
            background-color: #17a2b8 !important;
            color: #ffffff !important;
        }

        body.dark-mode .badge.bg-warning {
            background-color: #ffc107 !important;
            color: #000000 !important;
        }

        body.dark-mode .text-center {
            color: #ffffff !important;
        }

        body.dark-mode .text-end {
            color: #ffffff !important;
        }

        body.dark-mode .text-start {
            color: #ffffff !important;
        }

        body.dark-mode a {
            color: #66b3ff !important;
        }

        body.dark-mode a:hover {
            color: #4da6ff !important;
        }

        body.dark-mode .text-decoration-none {
            color: #66b3ff !important;
        }

        body.dark-mode .text-decoration-none:hover {
            color: #4da6ff !important;
        }

        body.dark-mode .btn-link {
            color: #66b3ff !important;
        }

        body.dark-mode .btn-link:hover {
            color: #4da6ff !important;
        }

        body.dark-mode .mb-0,
        body.dark-mode .mb-1,
        body.dark-mode .mb-2,
        body.dark-mode .mb-3,
        body.dark-mode .mb-4 {
            color: #ffffff !important;
        }

        body.dark-mode .mt-0,
        body.dark-mode .mt-1,
        body.dark-mode .mt-2,
        body.dark-mode .mt-3,
        body.dark-mode .mt-4 {
            color: #ffffff !important;
        }

        body.dark-mode .alert-dismissible .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    @auth
        @include('layouts.header')
    @endauth

    <!-- Main Content -->
    <main class="container-fluid py-4">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Announcement Popup Modal -->
    @auth
    <div class="modal fade" id="announcementPopupModal" tabindex="-1" aria-labelledby="announcementPopupModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="announcementPopupModalLabel">
                        <i class="bi bi-megaphone"></i> Announcement
                        <span id="announcementBadge" class="badge bg-danger ms-2" style="display: none;">High Priority</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="closeAnnouncementModal" style="display: none;"></button>
                </div>
                <div class="modal-body" id="announcementPopupBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" id="announcementPopupFooter">
                    <button type="button" class="btn btn-secondary" id="remindLaterBtn" onclick="remindLaterAnnouncement()">
                        <i class="bi bi-clock"></i> Remind me later
                    </button>
                    <button type="button" class="btn btn-primary" id="acknowledgeBtn" onclick="acknowledgeAnnouncement()">
                        <i class="bi bi-check-circle"></i> Acknowledge
                    </button>
                    <button type="button" class="btn btn-info" id="viewDetailsBtn" onclick="viewAnnouncementDetails()" style="display: none;">
                        <i class="bi bi-info-circle"></i> View Details
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endauth

    <!-- Footer -->
    <footer class="mt-auto">
        <div class="container text-center">
            <p class="mb-0 text-muted">&copy; 2025-2026 BIH TECH. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(auth()->check() && auth()->user()->isBroker() && auth()->user()->broker_id)
    <!-- Notification Script -->
    <script>
        // Load notifications on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            // Refresh notifications every 30 seconds
            setInterval(loadNotifications, 30000);
        });

        function loadNotifications() {
            fetch('{{ route("notifications.index") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notificationBadge');
                    const list = document.getElementById('notificationsList');
                    const markAllRead = document.getElementById('markAllRead');
                    
                    if (data.unread_count > 0) {
                        badge.textContent = data.unread_count;
                        badge.style.display = 'block';
                        if (markAllRead) markAllRead.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                        if (markAllRead) markAllRead.style.display = 'none';
                    }
                    
                    if (data.notifications && data.notifications.length > 0) {
                        let html = '';
                        data.notifications.forEach(notif => {
                            const timeAgo = new Date(notif.created_at).toLocaleString();
                            const messageText = notif.message.replace(/<[^>]*>/g, '').substring(0, 100);
                            html += `
                                <div class="notification-item p-2 border-bottom" data-id="${notif.id}" onclick="markNotificationRead(${notif.id}, this)" style="cursor: pointer;">
                                    <div class="d-flex justify-content-between">
                                        <div class="flex-grow-1">
                                            <strong class="d-block ${!notif.read_at ? 'text-primary' : ''}">${notif.title}</strong>
                                            <small class="text-muted">${messageText}${messageText.length >= 100 ? '...' : ''}</small>
                                            <br><small class="text-muted">${timeAgo}</small>
                                        </div>
                                        ${!notif.read_at ? '<span class="badge bg-primary ms-2">New</span>' : ''}
                                    </div>
                                </div>
                            `;
                        });
                        list.innerHTML = html;
                    } else {
                        list.innerHTML = '<div class="text-center text-muted py-3"><small>No new notifications</small></div>';
                    }
                })
                .catch(error => {
                    console.error('Error loading notifications:', error);
                    const list = document.getElementById('notificationsList');
                    if (list) {
                        list.innerHTML = '<div class="text-center text-muted py-3"><small>Error loading notifications</small></div>';
                    }
                });
        }

        function markNotificationRead(notifId, element) {
            fetch('{{ url("notifications") }}/' + notifId + '/read', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && element) {
                    element.classList.add('opacity-50');
                    const badge = element.querySelector('.badge');
                    if (badge) badge.remove();
                    loadNotifications();
                }
            });
        }

        const markAllReadBtn = document.getElementById('markAllRead');
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                fetch('{{ route("notifications.read-all") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        loadNotifications();
                    }
                });
            });
        }
    </script>
    @endif
    
    <!-- Global Dark Mode JavaScript -->
    <script>
        // Global Dark Mode Toggle Function
        function toggleDarkMode() {
            const toggleHeader = document.getElementById('darkModeToggleHeader');
            const toggle = document.getElementById('darkModeToggle');
            const body = document.body;
            
            const isDark = (toggleHeader && toggleHeader.checked) || (toggle && toggle.checked);
            
            if (isDark) {
                body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'enabled');
                if (toggleHeader) toggleHeader.checked = true;
                if (toggle) toggle.checked = true;
            } else {
                body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', 'disabled');
                if (toggleHeader) toggleHeader.checked = false;
                if (toggle) toggle.checked = false;
            }
            
            // Update charts if they exist
            if (window.leadsStatusChart) window.leadsStatusChart.update();
            if (window.topBrokersWinsChart) window.topBrokersWinsChart.update();
            if (window.topBrokersVisitsChart) window.topBrokersVisitsChart.update();
        }

        // Load dark mode preference on page load
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode');
            const toggleHeader = document.getElementById('darkModeToggleHeader');
            const toggle = document.getElementById('darkModeToggle');
            
            if (darkMode === 'enabled') {
                document.body.classList.add('dark-mode');
                if (toggleHeader) toggleHeader.checked = true;
                if (toggle) toggle.checked = true;
            } else {
                document.body.classList.remove('dark-mode');
                if (toggleHeader) toggleHeader.checked = false;
                if (toggle) toggle.checked = false;
            }
        });

        // Listen for dark mode changes from other tabs/pages
        window.addEventListener('storage', function(e) {
            if (e.key === 'darkMode') {
                const toggleHeader = document.getElementById('darkModeToggleHeader');
                const toggle = document.getElementById('darkModeToggle');
                if (e.newValue === 'enabled') {
                    document.body.classList.add('dark-mode');
                    if (toggleHeader) toggleHeader.checked = true;
                    if (toggle) toggle.checked = true;
                } else {
                    document.body.classList.remove('dark-mode');
                    if (toggleHeader) toggleHeader.checked = false;
                    if (toggle) toggle.checked = false;
                }
            }
        });
    </script>
    
    @stack('scripts')
    
    @if(auth()->check() && auth()->user()->isBroker())
    <!-- Disable Right Click and Developer Tools for Broker -->
    <script>
        // Disable right click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return false;
        });

        // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
        document.addEventListener('keydown', function(e) {
            // Disable F12
            if (e.keyCode === 123) {
                e.preventDefault();
                return false;
            }
            // Disable Ctrl+Shift+I (Developer Tools)
            if (e.ctrlKey && e.shiftKey && e.keyCode === 73) {
                e.preventDefault();
                return false;
            }
            // Disable Ctrl+Shift+J (Console)
            if (e.ctrlKey && e.shiftKey && e.keyCode === 74) {
                e.preventDefault();
                return false;
            }
            // Disable Ctrl+U (View Source)
            if (e.ctrlKey && e.keyCode === 85) {
                e.preventDefault();
                return false;
            }
            // Disable Ctrl+S (Save Page)
            if (e.ctrlKey && e.keyCode === 83) {
                e.preventDefault();
                return false;
            }
            // Disable Ctrl+P (Print)
            if (e.ctrlKey && e.keyCode === 80) {
                e.preventDefault();
                return false;
            }
        });

        // Disable text selection (optional - can be removed if needed)
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });

        // Disable drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
    </script>
    @endif
    
    <!-- Announcement Popup Script -->
    @auth
    <script>
    let currentPopupQueue = [];
    let currentPopupIndex = 0;
    let isLoginCheck = {{ session('check_announcement_popups', false) ? 'true' : 'false' }};

    // Check for popups on page load (especially after login)
    document.addEventListener('DOMContentLoaded', function() {
        if (isLoginCheck) {
            // Check for popups after login (with delay to ensure page is fully loaded)
            setTimeout(checkForPopups, 500, true);
        } else {
            // Also check periodically for new popups (for "every_x_hours" frequency)
            checkForPopups(false);
        }
        
        // Check for popups every 5 minutes (for new announcements published while user is online)
        setInterval(() => checkForPopups(false), 5 * 60 * 1000);
    });

    function checkForPopups(isLogin = false) {
        fetch('{{ route("announcements.popups") }}?is_login=' + (isLogin ? '1' : '0'), {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.popups && data.popups.length > 0) {
                currentPopupQueue = data.popups;
                currentPopupIndex = 0;
                showNextPopup(isLogin);
            }
        })
        .catch(error => {
            console.error('Error checking for popups:', error);
        });
    }

    function showNextPopup(isLogin = false) {
        if (currentPopupIndex >= currentPopupQueue.length) {
            currentPopupQueue = [];
            currentPopupIndex = 0;
            return;
        }

        const popup = currentPopupQueue[currentPopupIndex];
        const modal = new bootstrap.Modal(document.getElementById('announcementPopupModal'));
        
        // Update modal content
        document.getElementById('announcementPopupModalLabel').innerHTML = 
            '<i class="bi bi-megaphone"></i> Announcement' + 
            (popup.sticky_until_acknowledged ? ' <span class="badge bg-danger ms-2">High Priority</span>' : '');
        
        document.getElementById('announcementBadge').style.display = popup.sticky_until_acknowledged ? 'inline' : 'none';
        
        let bodyContent = '<h5>' + popup.title + '</h5>';
        if (popup.description) {
            bodyContent += '<p class="text-muted mb-3"><small>' + popup.description + '</small></p>';
        }
        bodyContent += '<div class="alert alert-info">' + popup.message.replace(/\n/g, '<br>') + '</div>';
        
        // Show frequency tip if applicable
        if (popup.frequency === 'next_n_logins' && popup.frequency_value) {
            bodyContent += '<small class="text-muted"><i class="bi bi-info-circle"></i> This will appear on your next ' + popup.frequency_value + ' logins.</small>';
        }
        
        document.getElementById('announcementPopupBody').innerHTML = bodyContent;
        
        // Show/hide buttons based on sticky status
        const closeBtn = document.getElementById('closeAnnouncementModal');
        if (popup.sticky_until_acknowledged) {
            closeBtn.style.display = 'none'; // Can't close high priority popups
        } else {
            closeBtn.style.display = 'block';
        }
        
        // Store current popup ID for actions
        document.getElementById('announcementPopupModal').setAttribute('data-popup-id', popup.id);
        document.getElementById('announcementPopupModal').setAttribute('data-is-login', isLogin ? '1' : '0');
        
        // Show modal
        modal.show();
        
        // Mark as shown
        markPopupAsShown(popup.id, isLogin);
    }

    function markPopupAsShown(popupId, isLogin = false) {
        fetch('{{ url("/api/announcements") }}/' + popupId + '/mark-shown?is_login=' + (isLogin ? '1' : '0'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Popup marked as shown
        })
        .catch(error => {
            console.error('Error marking popup as shown:', error);
        });
    }

    function acknowledgeAnnouncement() {
        const modal = document.getElementById('announcementPopupModal');
        const popupId = modal.getAttribute('data-popup-id');
        
        fetch('{{ url("/api/announcements") }}/' + popupId + '/acknowledge', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Close modal
            const bootstrapModal = bootstrap.Modal.getInstance(modal);
            bootstrapModal.hide();
            
            // Show next popup if any
            currentPopupIndex++;
            setTimeout(() => showNextPopup(false), 500);
        })
        .catch(error => {
            console.error('Error acknowledging announcement:', error);
        });
    }

    function remindLaterAnnouncement() {
        const modal = document.getElementById('announcementPopupModal');
        const popupId = modal.getAttribute('data-popup-id');
        
        fetch('{{ url("/api/announcements") }}/' + popupId + '/remind-later?minutes=60', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            // Close modal
            const bootstrapModal = bootstrap.Modal.getInstance(modal);
            bootstrapModal.hide();
            
            // Show next popup if any
            currentPopupIndex++;
            setTimeout(() => showNextPopup(false), 500);
        })
        .catch(error => {
            console.error('Error setting remind later:', error);
        });
    }

    function viewAnnouncementDetails() {
        const modal = document.getElementById('announcementPopupModal');
        const popupId = modal.getAttribute('data-popup-id');
        window.location.href = '{{ url("/admin/announcements") }}/' + popupId;
    }

    // Handle modal close event
    document.getElementById('announcementPopupModal').addEventListener('hidden.bs.modal', function() {
        // Show next popup if any
        currentPopupIndex++;
        setTimeout(() => showNextPopup(false), 500);
    });
    </script>
    @endauth
</body>
</html>

