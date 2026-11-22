<!DOCTYPE html>
<html lang="ar" dir="rtl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>تسجيل موظف جديد - MED Link</title>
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
            max-width: 480px;
            width: 100%;
            border-radius: 1rem;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.1), 0 5px 15px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border-color);
            background: var(--bg-surface);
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
            <h5 class="fw-bold mb-1">إنشاء حساب موظف جديد</h5>
            <span class="text-muted small">أنشئ حساب مستخدم بصلاحيات النظام بواسطة اسمك وكلمة المرور</span>
        </div>

        <!-- Alert Message Container -->
@if($errors->any())

    @foreach($errors->all() as $error)
        <div class="alert alert-danger">
            {{ $error }}
        </div>
    @endforeach

@endif 
        <div id="authAlert" class="alert alert-danger d-none py-2 px-3 small" role="alert"></div>

        <!-- Registration Form (Direct Laravel Form Submission) -->
        <form id="registerForm" action="{{ route('store') }}" method="POST">

            @csrf
            <!-- Name Input -->
            <div class="mb-3">
                <label class="form-label fw-semibold small">الاسم الكامل للموظف <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="name" class="form-control" id="regName" placeholder="" required autofocus>
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <label class="form-label fw-semibold small mb-1">إنشاء كلمة المرور <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-shield-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control" id="regPass" placeholder="أدخل كلمة المرور (4 خانات على الأقل)" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassBtn1" title="إظهار / إخفاء كلمة المرور">
                        <i class="bi bi-eye" id="togglePassIcon1"></i>
                    </button>
                </div>
            </div>

            <!-- Confirm Password Input -->
            <div class="mb-4">
                <label class="form-label fw-semibold small mb-1">تأكيد كلمة المرور <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-shield-check text-muted"></i></span>
                    <input type="password" name="password_confirmation" class="form-control" id="regPassConfirm" placeholder="أعد إدخال كلمة المرور" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassBtn2" title="إظهار / إخفاء كلمة المرور">
                        <i class="bi bi-eye" id="togglePassIcon2"></i>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" id="submitRegisterBtn">
                <i class="bi bi-person-plus-fill me-1"></i> إنشاء الحساب وتسجيل الدخول
            </button>
        </form>

   
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
