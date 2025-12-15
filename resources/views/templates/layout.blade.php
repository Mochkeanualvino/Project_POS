<!doctype html>
<html lang="en" dir="ltr">
  <!--begin::Head-->
  <head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <title>POSLite | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    
    <!-- Primary Meta Tags -->
    <meta name="author" content="POSLite Team" />
    <meta name="description" content="POSLite — A modern Point of Sale web application for managing sales, inventory, and customers efficiently." />
    <meta name="keywords" content="POSLite, point of sale, kasir online, admin dashboard, sales management, inventory system, Bootstrap 5, AdminLTE" />
    
    <!-- Accessibility -->
    <meta name="supported-color-schemes" content="light dark" />
    
    <!-- Stylesheets -->
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="{{ asset('css/adminlte.css') }}" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->

  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body" role="navigation" aria-label="Main Navigation">
        <div class="container-fluid">
          <!-- Start Navbar Left -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle Sidebar">
                <i class="bi bi-list" aria-hidden="true"></i>
              </a>
            </li>
          </ul>
          <!-- End Navbar Left -->

          <!-- Start Navbar Right -->
          <ul class="navbar-nav ms-auto">
            <!-- Fullscreen Toggle -->
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle Fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none" aria-hidden="true"></i>
              </a>
            </li>
            <!-- User Menu Dropdown -->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img
                  src="{{ asset('assets/img/roamer.jpg') }}"
                  class="user-image rounded-circle shadow"
                  alt="User Profile Picture"
                />
                <span class="d-none d-md-inline">K3nntzy.</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end" aria-label="User menu">
                <li class="user-header text-bg-secondary text-center">
                  <img
                    src="{{ asset('assets/img/roamer.jpg') }}"
                    class="rounded-circle shadow mb-2"
                    alt="User Profile Picture"
                    width="90"
                    height="90"
                  />
                  <p class="mb-0">
                    kenn alvino - Software Engineer<br />
                    <small>Member since Dec. 2025</small>
                  </p>
                </li>
                <li class="user-footer d-flex justify-content-between px-3">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                  <a href="/" class="btn btn-default btn-flat">Sign out</a>
                </li>
              </ul>
            </li>
          </ul>
          <!-- End Navbar Right -->
        </div>
      </nav>
      <!--end::Header-->

      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark" aria-label="Sidebar Navigation">
        <!-- Sidebar Brand -->
        <div class="sidebar-brand">
          <a href="/home" class="brand-link d-flex align-items-center gap-2">
            <img
              src="{{ asset('assets/img/k.jpg') }}"
              alt="K3nnPOS Logo"
              class="brand-image opacity-80 shadow rounded-circle"
              width="32"
              height="32"
            />
            <span class="brand-text fw-bold fs-5">K3nnPOS</span>
          </a>
        </div>

        <!-- Sidebar Navigation -->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main Sidebar Navigation">
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              aria-label="Sidebar Menu"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item">
                <a href="/home" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-house-door" aria-hidden="true"></i>
                  <p>Home</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/contact" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-telephone" aria-hidden="true"></i>
                  <p>Contact</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/about" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-info-circle" aria-hidden="true"></i>
                  <p>About</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/order" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-cart" aria-hidden="true"></i>
                  <p>Order</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/customer" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-people" aria-hidden="true"></i>
                  <p>Customer</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/category" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-tags" aria-hidden="true"></i>
                  <p>Category</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/product" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-box-seam" aria-hidden="true"></i>
                  <p>Product</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/report/daily" class="nav-link" role="menuitem">
                  <i class="nav-icon bi bi-clipboard" aria-hidden="true"></i>
                  <p>Daily Report</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>
      <!--end::Sidebar-->

      <!--begin::App Main-->
      <main class="app-main" role="main" tabindex="-1">
        <!-- Content Header -->
        <div class="app-content-header">
          <div class="container-fluid">
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-0">@yield('title')</h3>
              </div>
            </div>
          </div>
        </div>
        <!-- Content -->
        <div class="app-content">
          <div class="container-fluid">
            <!-- Place page content here -->
            @yield('content')
          </div>
        </div>
      </main>
      <!--end::App Main-->

      <!--begin::Footer-->
      <footer class="app-footer text-center py-3">
        <div class="float-end d-none d-sm-inline">Everything You Are</div>
        <strong>
          Copyright &copy; 2014-2025&nbsp;
          <a href="https://github.com/Mochkeanualvino" target="_blank" rel="noopener noreferrer" class="text-decoration-none">kenn</a>.
        </strong>
        All rights reserved.
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!-- Scripts -->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('js/adminlte.js') }}"></script>

    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>

    <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>

    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
      crossorigin="anonymous"
    ></script>
    <script>
      new Sortable(document.querySelector('.connectedSortable'), {
        group: 'shared',
        handle: '.card-header',
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>

    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>

    <!-- ChartJS (Demo Junk) -->
    <script>
      const sales_chart_options = {
        series: [
          { name: 'Digital Goods', data: [28, 48, 40, 19, 86, 27, 90] },
          { name: 'Electronics', data: [65, 59, 80, 81, 56, 55, 40] },
        ],
        chart: { height: 300, type: 'area', toolbar: { show: false } },
        legend: { show: false },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth' },
        xaxis: {
          type: 'datetime',
          categories: [
            '2023-01-01',
            '2023-02-01',
            '2023-03-01',
            '2023-04-01',
            '2023-05-01',
            '2023-06-01',
            '2023-07-01',
          ],
        },
        tooltip: { x: { format: 'MMMM yyyy' } },
      };

      const sales_chart = new ApexCharts(document.querySelector('#revenue-chart'), sales_chart_options);
      sales_chart.render();
    </script>

    <!-- jsvectormap -->
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/js/jsvectormap.min.js"
      integrity="sha256-/t1nN2956BT869E6H4V1dnt0X5pAQHPytli+1nTZm2Y="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/maps/world.js"
      integrity="sha256-XPpPaZlU8S/HWf7FZLAncLg2SAkP8ScUTII89x9D3lY="
      crossorigin="anonymous"
    ></script>
    <script>
      new jsVectorMap({
        selector: '#world-map',
        map: 'world',
      });

      // Sparkline charts
      const sparklineOptions = (data) => ({
        series: [{ data }],
        chart: { type: 'area', height: 50, sparkline: { enabled: true } },
        stroke: { curve: 'straight' },
        fill: { opacity: 0.3 },
        yaxis: { min: 0 },
        colors: ['#DCE6EC'],
      });

      new ApexCharts(document.querySelector('#sparkline-1'), sparklineOptions([1000, 1200, 920, 927, 931, 1027, 819, 930, 1021])).render();
      new ApexCharts(document.querySelector('#sparkline-2'), sparklineOptions([515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921])).render();
      new ApexCharts(document.querySelector('#sparkline-3'), sparklineOptions([15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21])).render();
    </script>

    @stack('script')
  </body>
  <!--end::Body-->
</html>
