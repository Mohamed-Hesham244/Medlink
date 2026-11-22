@extends('layouts.main')

@section('content')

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

<main class="page-content">
            <!-- Filter & Search Toolbar -->
            <div class="card p-3 mb-4 shadow-sm">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-start-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="paymentSearchInput" class="form-control border-end-0" placeholder="ابحث باسم العميل...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="btn-group w-100" role="group">
               <button type="button" class="btn btn-outline-secondary active"
    data-type-filter="all">جميع العمليات</button>

<button type="button" class="btn btn-outline-success"
    data-type-filter="Recieve">استلام النقديه فقط</button>

<button type="button" class="btn btn-outline-warning"
    data-type-filter="pay">دفع النقديه فقط</button>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-start text-muted small" id="paymentsCountDisplay">
                        سجل السندات المالية
                    </div>
                </div>
            </div>

            <!-- Payments Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>رقم العمليه</th>
                                <th>التاريخ والوقت</th>
                                <th>العميل / الجهة</th>
                                <th>نوع العمليه</th>
                                <th>المبلغ </th>
                                <th>الموظف المنفذ</th>
                                <th class="text-start">إيصال </th>
                            </tr>
                        </thead>
                        <tbody id="paymentsTableBody">
                              @foreach($payments as $p)
          
                            <tr data-type="Receive">
                                <td class="fw-bold">#{{ $p->id }}</td>
                                <td class="small text-secondary">{{ $p->created_at->format('Y-m-d') }}</td>
                                <td class="fw-semibold">{{ $p->customer->name }}</td>
                                <td>
                                    @if ($p->type == 'pay')
                                    <span class="badge badge-pay">دفع </span>
                                        @else
                                        <span class="badge badge-receive">استلام</span>
                                        @endif


                                </td>
                                <td class="fw-bold fs-6 text-teal" style="color: var(--primary-color);">
                              {{ $p->money }}
                                </td>
                                <td class="small"><i class="bi bi-person ms-1"></i>{{ $p->user->name }}</td>
                                <td class="text-start">
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewReceipt(301, 'مستشفى الأمل التخصصي', 'Receive', 2500000, '2026-10-25 10:20', 'د. سارة جنكينز')" title="طباعة الإيصال">
                                        <i class="bi bi-file-earmark-text"></i> الإيصال
                                    </button>
                                </td>
                            </tr>

                     
                             @endforeach
                        </tbody>
                    </table>
                </div>
 <div id="paymentsPagination">
    {{ $payments->links() }}
</div>
            </div>
        </main>

<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addPaymentModalLabel">
                    <i class="bi bi-cash-stack text-primary ms-2"></i>تسجيل عمليه دفع جديده 
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
         <form id="addPaymentForm" method="post" action="{{ Route('payment.add') }}">
            @csrf

    <div class="mb-3 position-relative">
        <label class="form-label fw-semibold">
            اختر العميل / المورد <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text bg-white">
                <i class="bi bi-search text-muted"></i>
            </span>

            <input type="text" class="form-control"
                id="payCustSearchInput"
                placeholder="اكتب اسم العميل ..."
                autocomplete="off">
        </div>

        <input type="hidden" name="customer_id" id="selectedPayCustomerId">

        <div id="payCustSearchResults"
            class="list-group position-absolute w-100 shadow mt-1 bg-white"
            style="z-index: 1055; max-height: 200px; overflow-y: auto; display: none;">
        </div>

        <div id="selectedPayCustomerDisplay" class="mt-2 d-none">
            <span class="badge bg-primary-subtle text-primary p-2 d-flex align-items-center justify-content-between">
                <span>
                    <i class="bi bi-person-check-fill ms-1"></i>
                    <strong id="selectedPayCustomerNameText">-</strong>
                </span>

                <button type="button" class="btn-close me-2"
                    style="font-size: 0.65rem;"
                    onclick="clearSelectedPayCustomer()"></button>
            </span>
        </div>

        <small class="text-danger d-none" id="customerError">
            يجب اختيار العميل
        </small>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-6">
            <label class="form-label fw-semibold">
                نوع العملية <span class="text-danger">*</span>
            </label>

            <select class="form-select" name="type" id="payTypeSelect">
                <option value="0" disabled selected>نوع العملية</option>
                <option value="Recieve">استلام نقدية</option>
                <option value="pay">دفع نقدية</option>
            </select>

            <small class="text-danger d-none" id="typeError">
                يجب اختيار نوع العملية
            </small>
        </div>

        <div class="col-6">
            <label class="form-label fw-semibold">
                المبلغ <span class="text-danger">*</span>
            </label>

            <input type="number" name="money" class="form-control"
                id="payAmountInput" min="1" step="any">

            <small class="text-danger d-none" id="amountError">
                يجب إدخال مبلغ صحيح أكبر من صفر
            </small>
        </div>
    </div>

    <button type="submit" class="btn btn-primary" id="savePaymentBtn">
        تأكيد وتسجيل العملية
    </button>

</form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('order')
<button class="btn btn-primary btn-sm d-flex align-items-center gap-2" id="openAddPaymentBtn">
                    <i class="bi bi-plus-circle"></i>
                    <span>تسجيل عمليه دفع جديده</span>
                </button>
@endsection


@section('js')
<script>

const searchInput = document.getElementById('paymentSearchInput');
const tableBody = document.getElementById('paymentsTableBody');
const countDisplay = document.getElementById('paymentsCountDisplay');
const filterButtons = document.querySelectorAll('[data-type-filter]');

let currentType = 'all';
let searchTimer = null;

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function formatDate(date) {
    if (!date) return '-';

    return new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Africa/Cairo',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    }).format(new Date(date));
}

function renderPayments(payments) {
    tableBody.innerHTML = '';

    if (payments.length === 0) {
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    لا توجد سجلات مطابقة للبحث
                </td>
            </tr>
        `;
        return;
    }

    payments.forEach(p => {
        const isPay = p.type === 'pay';

        tableBody.innerHTML += `
            <tr>
                <td class="fw-bold">#${escapeHtml(p.id)}</td>

                <td class="small text-secondary">
                    ${escapeHtml(formatDate(p.created_at))}
                </td>

                <td class="fw-semibold">
                    ${escapeHtml(p.customer?.name ?? '-')}
                </td>

                <td>
                    <span class="badge ${isPay ? 'bg-warning text-dark' : 'bg-success'}">
                        ${isPay ? 'دفع' : 'استلام'}
                    </span>
                </td>

                <td class="fw-bold fs-6" style="color: var(--primary-color);">
                    ${Number(p.money).toLocaleString('en-US')}
                </td>

                <td class="small">
                    <i class="bi bi-person ms-1"></i>
                    ${escapeHtml(p.user?.name ?? '-')}
                </td>

                <td class="text-start">
                    <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        data-payment-id="${escapeHtml(p.id)}">
                        <i class="bi bi-file-earmark-text"></i> الإيصال
                    </button>
                </td>
            </tr>
        `;
    });
}

function loadPayments(page = 1) {
    const params = new URLSearchParams();

    params.set('type', currentType);
    params.set('name', searchInput.value.trim());
    params.set('page', page);

    fetch(`${window.location.pathname}?${params.toString()}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to load payments');
        }

        return response.json();
    })
    .then(data => {
        renderPayments(data.payments);

        document.getElementById('paymentsPagination').innerHTML =
            data.links;

        countDisplay.textContent =
            `إجمالي السجلات: ${Number(data.total).toLocaleString('en-US')}`;
    })
    .catch(error => {
        console.error(error);
    });
}

// Search
searchInput.addEventListener('input', function () {
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {
        loadPayments();
    }, 400);
});

// Filter
filterButtons.forEach(button => {
    button.addEventListener('click', function () {
        filterButtons.forEach(btn => btn.classList.remove('active'));

        this.classList.add('active');

        currentType = this.dataset.typeFilter;

        loadPayments();
    });
});

// Pagination
document.addEventListener('click', function (e) {
    const link = e.target.closest('#paymentsPagination a');

    if (!link) return;

    e.preventDefault();

    const url = new URL(link.href);
    const page = url.searchParams.get('page') || 1;

    loadPayments(page);
});

</script>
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
</script>
<script>
    
    const openAddPaymentBtn = document.getElementById('openAddPaymentBtn');
const addPaymentModal = document.getElementById('addPaymentModal');

openAddPaymentBtn.addEventListener('click', function () {
    const modal = new bootstrap.Modal(addPaymentModal);
    modal.show();
});



const payCustSearchInput = document.getElementById('payCustSearchInput');
const payCustSearchResults = document.getElementById('payCustSearchResults');
const selectedPayCustomerId = document.getElementById('selectedPayCustomerId');
const selectedPayCustomerDisplay = document.getElementById('selectedPayCustomerDisplay');
const selectedPayCustomerNameText = document.getElementById('selectedPayCustomerNameText');

let payCustomerSearchTimer = null;

payCustSearchInput.addEventListener('input', function () {

    clearTimeout(payCustomerSearchTimer);

    // إلغاء العميل المختار عند تغيير البحث
    selectedPayCustomerId.value = '';
    selectedPayCustomerDisplay.classList.add('d-none');

    let search = this.value.trim();

    if (search.length < 2) {
        payCustSearchResults.style.display = 'none';
        return;
    }

    payCustomerSearchTimer = setTimeout(() => {

        fetch(`/search.customers?search=${encodeURIComponent(search)}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Customer search failed');
            }

            return response.json();
        })
        .then(data => {

            payCustSearchResults.innerHTML = '';

            if (!data.data || data.data.length === 0) {
                payCustSearchResults.innerHTML = `
                    <div class="list-group-item text-center text-muted">
                        لا يوجد عملاء مطابقون للبحث
                    </div>
                `;

                payCustSearchResults.style.display = 'block';
                return;
            }

            data.data.forEach(customer => {

                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'list-group-item list-group-item-action';
                button.textContent = customer.name;

                button.addEventListener('click', function () {
                    selectPayCustomer(customer.id, customer.name);
                });

                payCustSearchResults.appendChild(button);
            });

            payCustSearchResults.style.display = 'block';

        })
        .catch(error => {
            console.error(error);
            payCustSearchResults.style.display = 'none';
        });

    }, 400);
});

function selectPayCustomer(id, name) {

    selectedPayCustomerId.value = id;
    selectedPayCustomerNameText.textContent = name;

    selectedPayCustomerDisplay.classList.remove('d-none');

    payCustSearchInput.value = '';
    payCustSearchResults.style.display = 'none';
}

function clearSelectedPayCustomer() {

    selectedPayCustomerId.value = '';

    selectedPayCustomerNameText.textContent = '-';

    selectedPayCustomerDisplay.classList.add('d-none');

    payCustSearchInput.value = '';
    payCustSearchInput.focus();
}


const paymentForm = document.getElementById('addPaymentForm');
const savePaymentBtn = document.getElementById('savePaymentBtn');

const payTypeSelect = document.getElementById('payTypeSelect');
const payAmountInput = document.getElementById('payAmountInput');

function showPaymentError(id, show) {
    document.getElementById(id).classList.toggle('d-none', !show);
}

paymentForm.addEventListener('submit', function (e) {

    const customerId = selectedPayCustomerId.value;
    const type = payTypeSelect.value;
    const amount = Number(payAmountInput.value);

    let valid = true;

    const customerInvalid = !customerId;
    showPaymentError('customerError', customerInvalid);

    if (customerInvalid) valid = false;


    const typeInvalid = !['Recieve', 'pay'].includes(type);
    showPaymentError('typeError', typeInvalid);

    if (typeInvalid) valid = false;


    const amountInvalid =
        payAmountInput.value.trim() === '' ||
        !Number.isFinite(amount) ||
        amount <= 0;

    showPaymentError('amountError', amountInvalid);

    if (amountInvalid) valid = false;


    if (!valid) {
        e.preventDefault();
    }

});
payTypeSelect.addEventListener('change', function () {
    showPaymentError('typeError', false);
});

payAmountInput.addEventListener('input', function () {
    showPaymentError('amountError', false);
});

</script>
@endsection