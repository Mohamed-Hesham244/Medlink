@extends('layouts.main')
@section('order')
<button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-2"
        data-bs-toggle="modal"
        data-bs-target="#addUserModal">

    <i class="bi bi-person-plus"></i>
    <span>إضافة موظف جديد</span>

</button>
@endsection
@section('content')

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <i class="bi bi-exclamation-triangle-fill me-2"></i>

        <strong>حصل خطأ:</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

    </div>
@endif

@if (session('success'))
    <div id="successAlert" class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div id="errorAlert" class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
    </div>
@endif


<div id="content-wrapper">

        <main class="page-content">
   

   
                <h2>Online users</h2>
            <!-- Users Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>المعرف</th>
                                <th>اسم الموظف</th>
                                <th>الفواتير</th>
                                <th>تسجيل المدفوعات</th>
                                <th>مسؤول نظام؟</th>
                                <th class="text-start">إدارة الصلاحيات</th>
                                <th>تسجيل خروج </th>
                                
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                              @foreach($users as $u)

                            <tr>
                                <td class="fw-bold">#{{ $u->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $u->name }}</div>
                                </td>

@if ($u->invoices)
<td><span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle-fill ms-1"></i>مسموح</span></td>
@else
<td><span class="badge bg-secondary-subtle text-muted"><i class="bi bi-x-circle ms-1"></i>محظور</span></td>
@endif


@if ($u->payments)
    
<td><span class="badge bg-info-subtle text-info"><i class="bi bi-check-circle-fill ms-1"></i>مسموح</span></td>
@else
<td><span class="badge bg-secondary-subtle text-muted"><i class="bi bi-x-circle ms-1"></i>محظور</span></td>
@endif


@if ($u->admin)
    
<td><span class="badge bg-dark text-white"><i class="bi bi-shield-lock-fill ms-1"></i>مسؤول</span></td>
@else
<td><span class="badge bg-light text-secondary border">موظف</span></td>
@endif

@if (Auth::user()->admin)
<td class="text-start">
<button
    type="button"
    class="btn btn-sm btn-outline-primary"

    onclick="openEditUserModal(
        {{ $u->id }},
        @js($u->name),
        {{ (int) $u->invoices }},
        {{ (int) $u->payments }},
        {{ (int) $u->admin }}
    )"

    data-bs-toggle="modal"
    data-bs-target="#editUserModal">

    <i class="bi bi-sliders ms-1"></i>
    الصلاحيات

</button>
                                    
                                  
                                  
                                    </button>
                                </td>

<td>
    <form action="{{ Route('forcelogout' , $u->id) }}" method="POST">
        
        
        <button type="submit" class="sidebar-logout" title="تسجيل الخروج">
            <i class="bi bi-box-arrow-left"></i>
        </button>
    </form>
</td>
@endif
                            </tr>

@endforeach
                        </tbody>
                    </table>
                </div>

            </div>

                <h2>All users</h2>
            <!-- Users Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>المعرف</th>
                                <th>اسم الموظف</th>
                                <th>الفواتير</th>
                                <th>تسجيل المدفوعات</th>
                                <th>مسؤول نظام؟</th>
                                <th class="text-start">إدارة الصلاحيات</th>
                                <th>تسجيل خروج </th>
                                
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                              @foreach($users2 as $u)

                            <tr>
                                <td class="fw-bold">#{{ $u->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $u->name }}</div>
                                </td>

@if ($u->invoices)
<td><span class="badge bg-success-subtle text-success"><i class="bi bi-check-circle-fill ms-1"></i>مسموح</span></td>
@else
<td><span class="badge bg-secondary-subtle text-muted"><i class="bi bi-x-circle ms-1"></i>محظور</span></td>
@endif


@if ($u->payments)
    
<td><span class="badge bg-info-subtle text-info"><i class="bi bi-check-circle-fill ms-1"></i>مسموح</span></td>
@else
<td><span class="badge bg-secondary-subtle text-muted"><i class="bi bi-x-circle ms-1"></i>محظور</span></td>
@endif


@if ($u->admin)
    
<td><span class="badge bg-dark text-white"><i class="bi bi-shield-lock-fill ms-1"></i>مسؤول</span></td>
@else
<td><span class="badge bg-light text-secondary border">موظف</span></td>
@endif

@if (Auth::user()->admin)
<td class="text-start">
<button
    type="button"
    class="btn btn-sm btn-outline-primary"

    onclick="openEditUserModal(
        {{ $u->id }},
        @js($u->name),
        {{ (int) $u->invoices }},
        {{ (int) $u->payments }},
        {{ (int) $u->admin }}
    )"

    data-bs-toggle="modal"
    data-bs-target="#editUserModal">

    <i class="bi bi-sliders ms-1"></i>
    الصلاحيات

</button>
                                    
                                  
                                  
                                    </button>
                                </td>

<td>
    <form action="{{ Route('deleteuser' , $u->id) }}" method="POST">
        
        
        <button type="submit" onclick="confirm('Are you sure that you want to delete this user?')" class="sidebar-logout" title="تسجيل الخروج">
            <i class="bi bi-box-arrow-left"></i>
        </button>
    </form>
</td>
@endif
                            </tr>

@endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </main>
    </div>

<div class="modal fade" id="addUserModal" tabindex="-1"
     aria-labelledby="addUserModalLabel"
     aria-hidden="true">   <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addUserModalLabel">
                    <i class="bi bi-person-plus text-primary ms-2"></i>إنشاء حساب موظف جديد
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form action="{{ Route('Peremission.adduser') }}" method="post">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">الاسم الكامل للموظف <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" id="addUserName" required>
                    </div>
        
                    <div class="mb-3">
                        <label class="form-label fw-semibold">كلمة المرور (`pass`) <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" id="addUserPass" placeholder="أدخل كلمة المرور">
                    </div>

                    <!-- 4 GRANULAR PERMISSION SWITCHES -->
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <h6 class="fw-bold mb-3 text-primary">
                            <i class="bi bi-key-fill ms-1"></i>الصلاحيات والعمليات التشغيلية للموظف
                        </h6>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" name="invoices" type="checkbox" id="addCanSale" >
                            <label class="form-check-label fw-semibold" for="addCanSale">صلاحية إصدار الفواتير  (`invoices`)</label>
                        </div>

                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" name="payments" type="checkbox" id="addCanPayment">
                            <label class="form-check-label fw-semibold" for="addCanPayment">صلاحية تسجيل السندات المالية (`can_payment`)</label>
                        </div>
                        <hr class="my-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" name="admin" type="checkbox" id="addIsAdmin">
                            <label class="form-check-label fw-bold text-dark" for="addIsAdmin">تعيين كمسؤول للنظام (`is_admin`)</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary" id="saveAddUserBtn">حفظ الموظف</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editUserModal" tabindex="-1"
     aria-labelledby="editUserModalLabel"
     aria-hidden="true">

    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editUserModalLabel">
                    <i class="bi bi-shield-lock text-primary ms-2"></i>
                    تعديل بيانات الموظف
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ Route('peremission.updateuser') }}" method="POST">

                @csrf

                @method('PUT')

                <div class="modal-body">

                    <input type="hidden" name="id" id="editUserId">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            اسم الموظف
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               id="editUserName"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            تحديث كلمة المرور (اختياري)
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               id="editUserPass"
                               placeholder="اتركه فارغاً للإبقاء على كلمة المرور الحالية">
                    </div>

                    <div class="p-3 bg-light rounded-3 border mb-3">

                        <h6 class="fw-bold mb-3 text-primary">
                            <i class="bi bi-sliders ms-1"></i>
                            الصلاحيات التشغيلية
                        </h6>

                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="invoices"
                                   value="1"
                                   id="editCanBuy">

                            <label class="form-check-label" for="editCanBuy">
                                صلاحية إنشاء الفواتير
                            </label>
                        </div>

                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="payments"
                                   value="1"
                                   id="editCanPayment">

                            <label class="form-check-label" for="editCanPayment">
                                صلاحية تسجيل المدفوعات المالية
                            </label>
                        </div>

                        <hr>

                        <div class="form-check form-switch">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="admin"
                                   value="1"
                                   id="editIsAdmin">

                            <label class="form-check-label fw-bold" for="editIsAdmin">
                                تعيين كمسؤول للنظام
                            </label>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        إلغاء
                    </button>

                    <button type="submit" class="btn btn-primary">
                        حفظ التعديلات
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>
@endsection


@section('js')

<script>
    setTimeout(function () {
    let alert = document.getElementById('errorAlert');

    if (alert) {
        let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    }
}, 3000);

setTimeout(function () {
    let alert = document.getElementById('successAlert');

    if (alert) {
        let bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
        bsAlert.close();
    }
}, 3000);

function openEditUserModal(id, name, invoices, payments, admin) {

    document.getElementById('editUserId').value = id;

    document.getElementById('editUserName').value = name;

    document.getElementById('editUserPass').value = '';

    document.getElementById('editCanBuy').checked = invoices == 1;

    document.getElementById('editCanPayment').checked = payments == 1;

    document.getElementById('editIsAdmin').checked = admin == 1;

}
</script>

@endsection