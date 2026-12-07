  <!-- ==========================================
         START: Sidebar Component
         Highly polished, dark-green sticky navigation
         ========================================== -->
  <div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>Admin TaskList</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">
      <!-- Group: Menu -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <!-- dashboard -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" id="menu-overview" title="Overview">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>

        <!-- data tugas -->
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="{{ route('admin.data-tugas') }}"
                class="sidebar-menu-link {{ request()->routeIs('admin.data-tugas') ? 'active' : '' }}"
                id="menu-tugas" title="Data Tugas">
                <i class="bi bi-book"></i>
                <span>Data Tugas</span>
            </a>
          </li>
        </ul>

      </div>
    </div>

    
<!-- Sidebar Profile Card -->
<div class="sidebar-profile">
    <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
         alt="Administrator"
         class="sidebar-profile-img">

    <div class="sidebar-profile-info">
        <div class="sidebar-profile-name">
            Administrator
        </div>

        <div class="sidebar-profile-email">
            TaskList Admin
        </div>
    </div>
</div>

  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->
