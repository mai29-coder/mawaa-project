<!doctype html>
<html lang="ar" dir="rtl">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>منصة مأوى || @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="preload" href="{{ asset('cms/css/adminlte.css') }}" as="style" />

    <!-- Fonts: Cairo لخط عربي مشابه وأنيق -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet" />

    <!-- OverlayScrollbars & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" crossorigin="anonymous" />

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('cms/css/adminlte.css') }}" />

    <style>
      :root {
        --maawa-sidebar: #0c2a3e;       /* كحلي بترولي داكن */
        --maawa-sidebar-dark: #081c29;
        --maawa-teal: #129ea0;          /* فيروزي العنصر النشط */
        --maawa-teal-hover: #0e8284;
        --maawa-gold-badge: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        --maawa-bg: #eef2f5;            /* خلفية المحتوى الهادئة */
      }

      body {
        font-family: 'Cairo', sans-serif !important;
        background-color: var(--maawa-bg);
      }

      /* الشريط الجانبي */
      .app-sidebar {
        background: linear-gradient(180deg, var(--maawa-sidebar) 0%, var(--maawa-sidebar-dark) 100%) !important;
        border-left: none !important;
      }
      .app-sidebar .sidebar-brand {
        background: rgba(255, 255, 255, 0.03);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 1rem;
      }
      .app-sidebar .brand-text {
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 1.15rem;
      }
      .sidebar-menu .nav-header {
        color: #7ca3b8 !important;
        font-size: 0.78rem;
        font-weight: 700;
        padding: 0.75rem 1rem 0.25rem;
      }
      .sidebar-menu .nav-link {
        color: #d6e4ec !important;
        border-radius: 8px;
        margin: 2px 8px;
        transition: all 0.2s ease;
      }
      .sidebar-menu .nav-link:hover {
        background: rgba(18, 158, 160, 0.18) !important;
        color: #ffffff !important;
      }
      .sidebar-menu .nav-link.active {
        background: linear-gradient(90deg, #168aad 0%, #129ea0 100%) !important;
        color: #ffffff !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(18, 158, 160, 0.35);
      }

      /* الشريط العلوي (Navbar) كما في الصورة */
      .app-header {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 2px 10px rgba(12, 42, 62, 0.05);
        padding: 0.6rem 1rem;
      }
      .maawa-top-badge {
        background: var(--maawa-gold-badge);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 0.35rem 1rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 3px 10px rgba(245, 158, 11, 0.35);
        text-decoration: none;
      }

      /* خلفية المحتوى الرئيسية */
      .app-main {
        background-color: var(--maawa-bg);
      }
      .app-content-header h1 {
        font-weight: 800;
        color: #0c2a3e;
        font-size: 1.5rem;
      }

      /* البطاقات والجداول */
      .card {
        border: none !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 18px rgba(12, 42, 62, 0.06) !important;
        background: #ffffff;
      }
      .card-header {
        background: transparent !important;
        border-bottom: 1px solid #edf2f7 !important;
        padding: 1rem 1.25rem;
      }

      /* زر الإضافة الفيروزي */
      .btn-maawa {
        background: linear-gradient(135deg, #168aad 0%, #129ea0 100%);
        color: #ffffff !important;
        border: none;
        border-radius: 50px;
        padding: 0.45rem 1.2rem;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(18, 158, 160, 0.3);
      }
      .btn-maawa:hover {
        background: linear-gradient(135deg, #127493 0%, #0e8284 100%);
        color: #ffffff !important;
      }

      /* الفوتر */
      .app-footer {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        font-size: 0.88rem;
      }
    </style>

    @yield('style')
  </head>

  <body class="layout-fixed sidebar-expand-lg">
    <div class="app-wrapper">
      <!-- الشريط العلوي (Navbar) -->
      <nav class="app-header navbar navbar-expand bg-white">
        <div class="container-fluid">
          <!-- يمين الهيدر: زر القائمة + شارة المنصة -->
          <ul class="navbar-nav align-items-center gap-2">
            <li class="nav-item">
              <a class="nav-link text-dark" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                <i class="bi bi-list fs-4"></i>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ url('/dashboard') }}" class="maawa-top-badge">
                <i class="bi bi-stars"></i>
                منصة مأوى
              </a>
            </li>
          </ul>

          <!-- يسار الهيدر: ملء الشاشة + مدير النظام -->
          <ul class="navbar-nav ms-auto align-items-center gap-2">
            <li class="nav-item">
              <a class="nav-link text-secondary" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>

            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-dark fw-semibold" data-bs-toggle="dropdown">
                <img
                  src="{{ asset('cms/assets/img/user2-160x160.jpg') }}"
                  class="user-image rounded-circle shadow-sm"
                  alt="User Image"
                />
                <span class="d-none d-md-inline">{{ auth()->user()->full_name ?? 'مدير النظام' }}</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-white" style="background-color: #0c2a3e;">
                  <img src="{{ asset('cms/assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow" alt="User Image" />
                  <p>
                    {{ auth()->user()->full_name ?? 'مدير النظام' }}
                    <small>{{ auth()->user()->email ?? 'admin@maawa.com' }}</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="#" class="btn btn-outline-secondary btn-sm">الملف الشخصي</a>
                  <a href="#" class="btn btn-outline-danger btn-sm float-end">تسجيل الخروج</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <!-- الشريط الجانبي (Sidebar) -->
      <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="{{ url('/dashboard') }}" class="brand-link text-decoration-none d-flex align-items-center gap-2">
            <img
              src="{{ asset('cms/assets/img/AdminLTELogo.png') }}"
              alt="Maawa Logo"
              class="brand-image rounded-circle shadow-sm"
            />
            <span class="brand-text">منصة مأوى</span>
          </a>
        </div>

        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="{{ url('/dashboard') }}" class="nav-link active">
                  <i class="nav-icon bi bi-grid-1x2-fill"></i>
                  <p>الرئيسية (Dashboard)</p>
                </a>
              </li>

              <li class="nav-header">إدارة المآوي والطلبات</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-house-door"></i>
                  <p>إدارة المآوي <i class="nav-arrow bi bi-chevron-left"></i></p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>عرض جميع المآوي</p></a></li>
                  <li class="nav-item"><a href="#" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>إضافة مأوى جديد</p></a></li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-calendar2-check"></i>
                  <p>الطلبات والحجوزات</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-stars"></i>
                  <p>الخدمات الإضافية</p>
                </a>
              </li>

              <li class="nav-header">إدارة الحسابات</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-people"></i>
                  <p>المشرفين والمستخدمين</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-shield-check"></i>
                  <p>الأدوار والصلاحيات</p>
                </a>
              </li>

              <li class="nav-header">المواقع الجغرافية</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-geo-alt"></i>
                  <p>المحافظات والمناطق</p>
                </a>
              </li>

              <li class="nav-header">النظام</li>
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-gear"></i>
                  <p>إعدادات المنصة</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="#" class="nav-link text-danger-emphasis">
                  <i class="nav-icon bi bi-box-arrow-right"></i>
                  <p>تسجيل الخروج</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- المحتوى الرئيسي -->
      <main class="app-main">
        <div class="app-content-header py-3">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <h1 class="mb-0">@yield('main-title')</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}" class="text-decoration-none" style="color: #129ea0;">الرئيسية</a></li>
                    <li class="breadcrumb-item active" aria-current="page">@yield('sub-title')</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>

        <div class="app-content pb-4">
          <div class="container-fluid">
            @yield('content')
          </div>
        </div>
      </main>

      <!-- الفوتر -->
      <footer class="app-footer d-flex justify-content-between align-items-center">
        <strong>جميع الحقوق محفوظة &copy; {{ now()->year }} <span style="color: #129ea0;">منصة مأوى</span>.</strong>
        <span class="text-muted">الإصدار {{ env('APP_VERSION', '1.0') }}</span>
      </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('cms/js/adminlte.js') }}"></script>

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && window.innerWidth > 992) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
          });
        }
      });
    </script>

    @yield('script')
  </body>
</html>