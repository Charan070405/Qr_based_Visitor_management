<!DOCTYPE html>
<html
  lang="en"
  class="layout-navbar-fixed layout-menu-fixed layout-compact"
  dir="ltr"
  data-skin="default"
  data-assets-path="{{ asset('assets/') }}"
  data-template="vertical-menu-template-starter">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>@yield('title', 'My App')</title>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/iconify-icons.css') }}" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/pickr/pickr-themes.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

  <!-- Scrollbar CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

  <!-- Page CSS -->
  @yield('page-css')

  <!-- Helpers & Config -->
  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/template-customizer.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">

      <!-- ========== SIDEBAR MENU ========== -->
      <aside id="layout-menu" class="layout-menu menu-vertical menu">
        <div class="app-brand demo">
          <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
              <span class="text-primary">
                <svg width="32" height="22" viewBox="0 0 32 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M0.00172773 0V6.85398C0.00172773 6.85398 -0.133178 9.01207 1.98092 10.8388L13.6912 21.9964L19.7809 21.9181L18.8042 9.88248L16.4951 7.17289L9.23799 0H0.00172773Z" fill="currentColor"/>
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M7.77295 16.3566L23.6563 0H32V6.88383C32 6.88383 31.8262 9.17836 30.6591 10.4057L19.7824 22H13.6938L7.77295 16.3566Z" fill="currentColor"/>
                </svg>
              </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-3">Visitor Pass</span>
          </a>
          <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="icon-base ti menu-toggle-icon d-none d-xl-block"></i>
            <i class="icon-base ti tabler-x d-block d-xl-none"></i>
          </a>
        </div>

        <div class="menu-inner-shadow"></div>

        <ul class="menu-inner py-1">

        <li class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
            <a href="{{ url('dashboard') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-smart-home"></i>
            <div>Dashboard</div>
            </a>
        </li>

        <!-- <li class="menu-item {{ request()->is('about') ? 'active' : '' }}">
            <a href="{{ url('/about') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-info-circle"></i>
            <div>About</div>
            </a>
        </li>   -->

        @if(auth()->user()->hasPermission('visitor_pass'))
        <li class="menu-item {{ request()->is('visitor-pass') ? 'active' : '' }}">
            <a href="{{ route('visitor.index') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-qrcode"></i>
            <div>Visitor Pass</div>
            </a>
        </li>
        @endif

        @if(auth()->user()->hasPermission('approve_passes'))
        <li class="menu-item {{ request()->is('admin/passes') ? 'active' : '' }}">
        <a href="{{ route('admin.passes') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-shield-check"></i>
            <div>Approve Passes</div>
        </a>
        </li>
        <li class="menu-item {{ request()->is('security/scan') ? 'active' : '' }}">
        <a href="{{ route('security.scan') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-scan"></i>
            <div>Gate Scanner</div>
        </a>
        </li>
        @endif

        @if(auth()->user()->hasPermission('user_management'))
        <li class="menu-item {{ request()->is('admin/users') ? 'active' : '' }}">
            <a href="{{ route('admin.users') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-users"></i>
            <div>User Management</div>
            </a>
        </li>
        @endif

        @if(auth()->user()->hasPermission('roles_management'))
        <li class="menu-item {{ request()->is('admin/roles') ? 'active' : '' }}">
            <a href="{{ route('admin.roles') }}" class="menu-link">
            <i class="menu-icon icon-base ti tabler-lock-access"></i>
            <div>Roles & Permissions</div>
            </a>
        </li>
        @endif

        </ul>
      </aside>
      <!-- ========== END SIDEBAR ========== -->

      <div class="menu-mobile-toggler d-xl-none rounded-1">
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
          <i class="ti tabler-menu icon-base"></i>
          <i class="ti tabler-chevron-right icon-base"></i>
        </a>
      </div>

      <!-- ========== MAIN CONTENT ========== -->
      <div class="layout-page">

        <!-- Navbar -->
        <nav class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
              <i class="icon-base ti tabler-menu-2 icon-md"></i>
            </a>
          </div>
          <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
            <div class="navbar-nav align-items-center">

                <div class="nav-item dropdown me-2 me-xl-0">
                <a class="nav-link dropdown-toggle hide-arrow"
                    id="nav-theme"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <i class="icon-base ti tabler-sun icon-md theme-icon-active"></i>
                    <span class="d-none ms-2" id="nav-theme-text">Toggle theme</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="nav-theme-text">

                    {{-- Light --}}
                    <li>
                    <button type="button"
                            class="dropdown-item align-items-center"
                            data-bs-theme-value="light">
                        <i class="icon-base ti tabler-sun icon-md me-3" data-icon="sun"></i>
                        Light
                    </button>
                    </li>

                    {{-- Dark --}}
                    <li>
                    <button type="button"
                            class="dropdown-item align-items-center"
                            data-bs-theme-value="dark">
                        <i class="icon-base ti tabler-moon-stars icon-md me-3" data-icon="moon-stars"></i>
                        Dark
                    </button>
                    </li>

                    {{-- System --}}
                    <li>
                    <button type="button"
                            class="dropdown-item align-items-center"
                            data-bs-theme-value="system">
                        <i class="icon-base ti tabler-device-desktop-analytics icon-md me-3" data-icon="device-desktop-analytics"></i>
                        System
                    </button>
                    </li>

                </ul>
                </div>

            </div>

            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                {{-- user avatar dropdown stays here --}}
            </ul>
            </div>
          <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="{{ asset('assets/img/avatars/1.png') }}" alt class="rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="{{ route('profile') }}">
                      <i class="icon-base ti tabler-user icon-md me-3"></i><span>My Profile</span>
                    </a>
                  </li>
                  <li><div class="dropdown-divider my-1 mx-n2"></div></li>
                  <li>
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item">
                    <i class="icon-base ti tabler-power icon-md me-3"></i>
                    Log Out
                    </button>
                </form>
                </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
        <!-- / Navbar -->

        <!-- Content Wrapper -->
        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">

            @yield('content')   {{-- ← YOUR PAGE CONTENT GOES HERE --}}

          </div>

          <!-- Footer -->
          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
              <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                <div class="text-body">© {{ date('Y') }} Visitor Pass</div>
              </div>
            </div>
          </footer>
          <!-- / Footer -->

          <div class="content-backdrop fade"></div>
        </div>
        <!-- / Content Wrapper -->

      </div>
      <!-- / Layout Page -->
    </div>

    <div class="layout-overlay layout-menu-toggle"></div>
    <div class="drag-target"></div>
  </div>

  <!-- Core JS -->
  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/node-waves/node-waves.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/pickr/pickr.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/hammer/hammer.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

  @yield('page-js')
</body>
</html>
