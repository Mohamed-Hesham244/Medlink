<html lang="ar" dir="rtl" data-bs-theme="light"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MED Link</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @yield('css')
</head>
<body>

<div id="wrapper">
    <!-- SIDEBAR -->
    <aside id="sidebar">
        <a href="{{ Route('welcome') }}" class="sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-hospital"></i>
            </div>
            <span>MED Link</span>
        </a>

        <div class="sidebar-heading">الإدارة الرئيسية</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ Route('welcome') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>لوحة التحكم</span>
                </a>
            </li>
@if (Auth::user()->invoices)
    
<li class="nav-item">
    <a class="nav-link" href="{{ Route('invoices.all') }}">
        <i class="bi bi-receipt-cutoff"></i>
        <span>الفواتير (بيع / شراء)</span>
    </a>
</li>
@endif
            
            <li class="nav-item">
                <a class="nav-link" href="{{ Route('items.all') }}">
                    <i class="bi bi-capsule"></i>
                    <span>الأدوية والمخزون</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ Route('customers.all') }}">
                    <i class="bi bi-people-fill"></i>
                    <span>العملاء والمستشفيات</span>
                </a>
            </li>
      @if (Auth::user()->payments)
          
      <li class="nav-item">
          <a class="nav-link" href="{{ Route('payments') }}">
              <i class="bi bi-cash-stack"></i>
              <span>العمليات المالية</span>
            </a>
        </li>
        @endif
        
        @if (Auth::user()->admin)
            
        <li class="nav-item">
            <a class="nav-link" href="{{ Route('Peremission.index') }}">
                <i class="bi bi-person-badge-fill"></i>
                <span>الموظفون والصلاحيات</span>
            </a>
        </li>
        
        @endif
    
        </ul>

<div class="sidebar-footer p-3">
    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 sidebar-profile">

        <div class="d-flex align-items-center gap-2 overflow-hidden">

            <div class="sidebar-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="overflow-hidden">
                <div class="sidebar-user-name text-white fw-bold text-truncate">
                    {{ Auth::user()->name }}
                </div>

            </div>

        </div>

        <form action="{{ Route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="sidebar-logout"
                    title="تسجيل الخروج">
                <i class="bi bi-box-arrow-left"></i>
            </button>
        </form>

    </div>
</div>
    </aside>

    <div id="sidebarOverlay"></div>
    <!-- CONTENT WRAPPER -->
    <div id="content-wrapper">
        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="btn btn-link text-secondary ms-3 p-0" id="sidebarToggle">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div class="d-none d-md-block">
                    <h5 class="mb-0 fw-bold">لوحة التحكم</h5>
                    <span class="text-secondary small">نظام MED Link لإدارة التوزيع الطبي والمعاملات المالية</span>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary rounded-circle p-2" id="themeToggleBtn" title="تبديل المظهر" style="width: 38px; height: 38px;">
                    <i class="bi bi-moon-stars-fill text-secondary" id="themeIcon"></i>
                </button>

                @yield('order')
         
          
            </div>
        </header>

        <!-- PAGE CONTENT -->
        
        @yield('content')


    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Current Date display helper
    const dateEl = document.getElementById('welcomeCurrentDate');
    if (dateEl) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const today = new Date().toLocaleDateString('ar-EG', options);
        dateEl.innerHTML = `<i class="bi bi-calendar3 ms-1"></i> اليوم: ${today}`;
    }
});
</script>
@yield('js')


</body>
</html>