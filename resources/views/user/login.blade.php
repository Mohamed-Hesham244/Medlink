<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل الدخول - نظام MED Link الطبي</title>
    <!-- Bootstrap 5 RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <style>
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 10% 20%, rgba(13, 148, 136, 0.08) 0%, rgba(2, 132, 199, 0.05) 90%);
            padding: 2rem 1rem;
        }
        .auth-card {
            max-width: 460px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.1), 0 5px 15px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
        }
        .demo-chip {
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.8rem;
        }
        .demo-chip:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Theme Toggle in Corner -->
<div class="position-fixed top-0 start-0 p-3" style="z-index: 1060;">
    <button class="btn btn-sm btn-outline-secondary rounded-circle p-2" id="themeToggleBtn" title="تبديل المظهر" style="width: 38px; height: 38px;">
        <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
    </button>
</div>

<div class="auth-wrapper">
    <div class="auth-card p-4 p-sm-5">
        <!-- Brand Header -->
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle text-white mb-3 shadow" 
                 style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
             <img width="200px" src="{{ asset('assets/images/1.jpeg') }}" alt="">
          
            </div>
            <h3 class="fw-bold mb-1">MED Link</h3>
            <p class="text-secondary small mb-0">نظام إدارة مخزن الرحمه</p>
        </div>

        <div class="mb-4 text-center">
            <h5 class="fw-bold mb-1">تسجيل الدخول إلى حسابك</h5>
            <span class="text-muted small">أدخل اسم المستخدم وكلمة المرور الخاصة بك للمتابعة</span>
        </div>
@if($errors->any())

    @foreach($errors->all() as $error)
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @endforeach

@endif
        <div id="authAlert" class="alert alert-danger d-none py-2 px-3 small" role="alert"></div>

        <!-- Login Form (Direct Laravel Form Submission) -->
        <form id="loginForm" action="{{ route('login') }}" method="POST">
                @csrf
            <!-- Name / Username Input -->
            <div class="mb-3">
                <label class="form-label fw-semibold small">اسم المستخدم  <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="name" class="form-control" id="loginName" placeholder="ادخل اسم المستخدم" required autofocus>
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-semibold small mb-0">كلمة المرور <span class="text-danger">*</span></label>
                </div>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-shield-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" id="loginPass" placeholder="أدخل كلمة المرور" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassBtn" title="إظهار / إخفاء كلمة المرور">
                        <i class="bi bi-eye" id="togglePassIcon"></i>
                    </button>
                </div>
            </div>


            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="submitLoginBtn">
                <i class="bi bi-box-arrow-in-left me-1"></i> تسجيل الدخول
            </button>
        </form>

    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
