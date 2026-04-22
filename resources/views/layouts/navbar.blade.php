<nav class="topbar">
    <div class="topbar-left">
        <button class="toggle-btn" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <div class="page-title">@yield('page-title', 'Dashboard')</div>
            <div class="page-date" id="currentDateTime"></div>
        </div>
    </div>
    @php
        $avatarColors = [
            'admin' => '#dc3545',
            'petugas' => '#0d6efd',
        ];
    @endphp
    <div class="topbar-right">
        <div class="user-dropdown" data-bs-toggle="dropdown">
            <div class="user-avatar" style="background: {{ $avatarColors[Auth::user()->role] ?? '#ccc' }}">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <div class="user-name">{{ Auth::user()->name ?? 'Null' }}</div>
                <div class="user-role">{{ Auth::user()->role ?? 'Not Found' }}</div>
            </div>
        </div>
    </div>
</nav>
