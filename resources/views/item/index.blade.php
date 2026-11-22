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
            <!-- ONLY CRITICAL STOCK (<=15) IN THE HEAD -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card p-3 border-danger shadow-sm" style="border-right: 5px solid #ef4444 !important; background-color: rgba(239, 68, 68, 0.04);">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span class="text-danger small fw-bold text-uppercase">
                                    <i class="bi bi-exclamation-triangle-fill ms-1"></i>المخزون الحرج (≤ 15 قطعة)
                                </span>
                                <h2 class="fw-bold text-danger mb-0 mt-1" id="metricLowStockCount">{{ $criticalstock }} أدوية</h2>
                                <div class="text-muted small mt-1">تتطلب إعادة طلب وتوريد عاجل من الموردين</div>
                            </div>
                            <div class="stat-icon-wrapper stat-icon-danger">
                                <i class="bi bi-capsule-pill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<div class="card p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-center">
        <div class="col-md-10">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-start-0">
                    <i class="bi bi-search text-muted"></i>
                </span>

                <input
                    type="text"
                    id="itemSearchInput"
                    class="form-control border-end-0"
                    placeholder="ابحث عن الدواء بالاسم أو رقم المعرف..."
                >
            </div>
        </div>
    </div>
</div>
            <!-- Items Table (No Category Column) -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 10%;">رقم الصنف</th>
                                <th style="width: 45%;">اسم الصنف </th>
                                <th style="width: 15%;">الكمية المتوفرة</th>
                                <th style="width: 15%;">حالة المخزون</th>
                                <th class="text-start" style="width: 15%;">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="itemsTableBody">
 @foreach($items as $item) 
                            <tr>
                                <td class="fw-bold">{{ $item->id }}</td>
                                <td>
                                    <div class="fw-semibold fs-6">{{ $item->title }}</div>
                                </td>
                                <td>
                                    <span class="fs-6 fw-bold text-dark">{{ $item->qty }}</span>
                                    <button class="btn btn-sm btn-link p-0 me-2 text-decoration-none" onclick="openAdjustModal(1, 'باراسيتامول 500 ملغم', 85)" title="تعديل الرصيد يدوياً">
                                        <i class="bi bi-plus-slash-minus text-primary"></i>
                                    </button>
                                </td>
                             
                             @if ($item->qty>15)
<td><span class="badge bg-success-subtle text-success">متوفر بالمخزون</span></td>
                            @elseif ($item->qty == 0)
<td><span class="badge bg-danger">نفد من المخزون (0)</span></td>
                            @else
<td><span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle-fill ms-1"></i>حرج (≤15)</span></td>
                             @endif
                             
                             
                             

                            
                                <td class="text-start">
                                    <button class="btn btn-sm btn-outline-info ms-1" onclick="viewMedicineInvoices({{ $item->id }},  @js($item->title), {{ $item->qty }})" title="عرض جميع فواتير هذا الدواء">
                                        <i class="bi bi-clock-history ms-1"></i>الفواتير
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="openEditModal({{ $item->id }}, '{{ $item->title }}')" title="تعديل الاسم أو المخزون">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                 
@endforeach 
                        </tbody>
                    </table>
                </div>
    <div id="paginationContainer">
    {{ $items->links() }}
</div>     
            </div>
        </main>



        <div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addItemModalLabel">
                    <i class="bi bi-capsule text-primary ms-2"></i>إضافة الصنف جديد
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="addItemForm" method="post" action="{{ Route('item.add') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">اسم الصنف  <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addTitle" name="title" required="">
                    </div>
             
                    <button type="submit" class="btn btn-primary" id="saveAddItemBtn">حفظ الصنف</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editItemModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">تعديل اسم الصنف</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="editItemForm" method="POST" action="{{ Route('item.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">اسم الصنف</label>
                        
                        <input type="text" id="item_id" name="item_id" hidden>
                        <input type="text" class="form-control"
                            name="title" id="editTitle">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        حفظ التغييرات
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="itemInvoicesModal" tabindex="-1" aria-labelledby="itemInvoicesModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="itemInvoicesModalLabel">
                    <i class="bi bi-clock-history text-primary ms-2"></i>سجل فواتير هذا الدواء (بيع / شراء)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-0 text-primary" id="historyItemTitle">باراسيتامول 500 ملغم</h4>
                        <span class="small text-muted">رقم الصنف: <span id="historyItemId">#1</span></span>
                    </div>
                    <div class="text-start">
                        <span class="small text-muted d-block">المخزون الحالي</span>
                        <h4 class="fw-bold mb-0 text-dark" id="historyItemStock">85 قطعة</h4>
                    </div>
                </div>

                <!-- Search Box for Medicine Invoices History -->
                <div class="input-group input-group-sm mb-3">
    <span class="input-group-text bg-white">
        <i class="bi bi-search text-muted"></i>
    </span>
    <input type="text"
        id="medicineInvoiceSearchInput"
        class="form-control"
        placeholder="ابحث باسم العميل...">
</div>

<div id="customerSearchResults"
     class="list-group mb-3"
     style="display: none;">
</div>
<input type="hidden" id="selectedInvoiceCustomerId">

                <!-- Invoices Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>النوع</th>
                                <th>التاريخ</th>
                                <th>العميل / الجهة</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-start">سعر الوحدة</th>
                                <th class="text-start">الخصم</th>
                                <th class="text-start">المجموع الفرعي</th>
                                <th class="text-center">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody id="itemInvoicesTbody">
         
        </tbody>
                    </table>
                </div>
                <!-- Medicine Invoices Modal Pagination -->
                <div id="medicineInvoicesPagination">

                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

@endsection


@section('js')
<script>
    let currentHistoryItemId = null;
async function viewMedicineInvoices(id, title, qty) {

    currentHistoryItemId = id;

    customerSearchInput.value = '';

    customerSearchResults.innerHTML = '';
    customerSearchResults.style.display = 'none';

    document.getElementById('selectedInvoiceCustomerId').value = '';

    document.getElementById('historyItemTitle').textContent = title;
    document.getElementById('historyItemId').textContent = '#' + id;
    document.getElementById('historyItemStock').textContent = qty + ' قطعة';

    const modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('itemInvoicesModal')
    );

    modal.show();

    const url = @json(route('items.invoices', ['id' => '__ID__']))
        .replace('__ID__', id);

    await fetchItemInvoices(url);
}
async function fetchItemInvoices(url) {

    const tbody = document.getElementById('itemInvoicesTbody');

    tbody.innerHTML = `
        <tr>
            <td colspan="9" class="text-center">
                جاري تحميل الفواتير...
            </td>
        </tr>
    `;

    try {

        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Failed to load invoices');
        }

        const result = await response.json();

        renderItemInvoices(result.data);

        document.getElementById('medicineInvoicesPagination').innerHTML = result.links;

    } catch (error) {

        console.error(error);

        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-danger">
                    حدث خطأ أثناء تحميل الفواتير
                </td>
            </tr>
        `;
    }
}
function renderItemInvoices(invoices) {

    const tbody = document.getElementById('itemInvoicesTbody');

    tbody.innerHTML = '';

    if (invoices.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="9" class="text-center text-muted">
                    لا توجد فواتير لهذا الصنف
                </td>
            </tr>
        `;
        return;
    }

    invoices.forEach(invoice => {

        const detail = invoice.d_invoice[0];

        tbody.innerHTML += `
            <tr>
                <td class="fw-bold">#${invoice.id}</td>

                <td>
                    ${invoice.type === 'sale'
                        ? '<span class="badge badge-sale">فاتورة بيع</span>'
                        : '<span class="badge badge-buy">فاتورة شراء</span>'}
                </td>

        <td>${new Date(invoice.created_at).toLocaleString('en-GB', {
    timeZone: 'Africa/Cairo',
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
})}</td>
                <td>${escapeHtml(invoice.customer?.name ?? '-')}</td>

                <td class="text-center fw-bold">${detail.qty}</td>

                <td>${detail.price}</td>

                <td class="text-danger">${detail.discount}</td>

                <td class="fw-bold">${((detail.qty*detail.price) - ((detail.discount/100)*(detail.qty*detail.price)))}</td>

                <td class="text-center">
                    <a href="/invoices/${invoice.id}"
                       class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-eye"></i>
                    </a>
                </td>
            </tr>
        `;
    });
}
document.getElementById('medicineInvoicesPagination')
    .addEventListener('click', function(e) {

        const link = e.target.closest('a');

        if (!link) return;

        e.preventDefault();

        fetchItemInvoices(link.href);

    });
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
const searchInput = document.getElementById('itemSearchInput');
const tableBody = document.getElementById('itemsTableBody');
const paginationContainer = document.getElementById('paginationContainer');

let timeout = null;
let controller = null;

async function fetchItems(url) {

    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    try {

        const response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error('Something went wrong');
        }

        const result = await response.json();

        tableBody.innerHTML = '';
result.data.forEach(item => {

    let stockStatus = '';

    if (item.qty > 15) {
        stockStatus = `
            <td>
                <span class="badge bg-success-subtle text-success">
                    متوفر بالمخزون
                </span>
            </td>
        `;
    } 
    else if (item.qty == 0) {
        stockStatus = `
            <td>
                <span class="badge bg-danger">
                    نفد من المخزون (0)
                </span>
            </td>
        `;
    } 
    else {
        stockStatus = `
            <td>
                <span class="badge bg-warning text-dark">
                    <i class="bi bi-exclamation-triangle-fill ms-1"></i>
                    حرج (≤15)
                </span>
            </td>
        `;
    }

    tableBody.innerHTML += `
        <tr>
            <td class="fw-bold">${item.id}</td>

            <td>
                <div class="fw-semibold fs-6">
                    ${escapeHtml(item.title)}
                </div>
            </td>

            <td>
                <span class="fs-6 fw-bold text-dark">
                    ${item.qty}
                </span>
            </td>

            ${stockStatus}

  <td class="text-start">
  <button type="button" class="btn btn-sm btn-outline-info"
    onclick='viewMedicineInvoices(
        ${item.id},
        ${JSON.stringify(item.title).replace(/'/g, "&#39;")},
        ${item.qty}
    )'>
    <i class="bi bi-clock-history ms-1"></i>الفواتير
</button>
<button class="btn btn-sm btn-outline-secondary"
    onclick="openEditModal(${item.id}, '${escapeHtml(item.title)}')">
    <i class="bi bi-pencil"></i>
</button>
</td>
        </tr>
    `;

});

        paginationContainer.innerHTML = result.links;

    } catch (error) {

        if (error.name !== 'AbortError') {
            console.error(error);
        }

    }
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

searchInput.addEventListener('input', function () {

    clearTimeout(timeout);

    timeout = setTimeout(() => {

        const url = new URL("{{ route('items.all') }}", window.location.origin);

        const search = this.value.trim();

        if (search !== '') {
            url.searchParams.set('search', search);
        }

        fetchItems(url);

    }, 500);

});

paginationContainer.addEventListener('click', function (e) {

    const link = e.target.closest('a');

    if (!link) return;

    e.preventDefault();

    fetchItems(link.href);

});
function openEditModal(id, name) {

    document.getElementById('editTitle').value = name;
    document.getElementById('item_id').value = id;

    const modal = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('editItemModal')
    );

    modal.show();
}

const customerSearchInput = document.getElementById('medicineInvoiceSearchInput');
const customerSearchResults = document.getElementById('customerSearchResults');

let customerSearchTimer;
let customerSearchController;

customerSearchInput.addEventListener('input', function () {

    clearTimeout(customerSearchTimer);

    const search = this.value.trim();

    if (search === '') {

    customerSearchResults.style.display = 'none';

    const url = @json(route('items.invoices', ['id' => '__ID__']))
        .replace('__ID__', currentHistoryItemId);

    fetchItemInvoices(url);

    return;
}

    document.getElementById('selectedInvoiceCustomerId').value = '';

    if (customerSearchController) {
        customerSearchController.abort();
    }

    if (search.length < 2) {
        customerSearchResults.style.display = 'none';
        customerSearchResults.innerHTML = '';
        return;
    }

    customerSearchTimer = setTimeout(() => {
        searchCustomers(search);
    }, 500);

});

async function searchCustomers(search) {

    if (customerSearchController) {
        customerSearchController.abort();
    }

    customerSearchController = new AbortController();

    const params = new URLSearchParams();
    params.set('search', search);

    try {

        const response = await fetch(
            `{{ route('customers.search') }}?${params.toString()}`,
            {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                signal: customerSearchController.signal
            }
        );

        if (!response.ok) {
            throw new Error('Failed to search customers');
        }

        const result = await response.json();

        customerSearchResults.innerHTML = '';

        if (result.data.length === 0) {
            customerSearchResults.innerHTML = `
                <div class="list-group-item text-muted text-center">
                    لا توجد نتائج
                </div>
            `;
        } else {

            result.data.forEach(customer => {

                customerSearchResults.innerHTML += `
                    <button type="button"
                        class="list-group-item list-group-item-action customer-search-result"
                        data-id="${customer.id}">

                        ${escapeHtml(customer.name)}
                    </button>
                `;

            });

        }

        customerSearchResults.style.display = 'block';

    } catch (error) {

        if (error.name !== 'AbortError') {
            console.error(error);
        }

    }
}

customerSearchResults.addEventListener('click', function(e) {

    const button = e.target.closest('.customer-search-result');

    if (!button) return;

    const customerId = button.dataset.id;

    document.getElementById('selectedInvoiceCustomerId').value = customerId;

    customerSearchInput.value = button.textContent.trim();

    customerSearchResults.style.display = 'none';

    const url = @json(route('items.invoices.customers', [
        'id' => '__ID__',
        'customer_id' => '__CUSTOMER_ID__'
    ]))
        .replace('__ID__', currentHistoryItemId)
        .replace('__CUSTOMER_ID__', customerId);

    fetchItemInvoices(url);

});
</script>



@endsection


@section('order')

<button class="btn btn-primary btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    <i class="bi bi-plus-circle"></i>
                    <span>إضافة صنف جديد</span>
</button>

@endsection