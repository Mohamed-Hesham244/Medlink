@extends('layouts.main')
@section('css')
<style>
    .customer-result.keyboard-active {
    background-color: #0d6efd !important;
    color: #fff !important;
}
    .item-result.keyboard-active {
    background-color: #0d6efd !important;
    color: #fff !important;
}
    table#lineItemsTable {
    margin-bottom: 105px;
}
    .item-search-results {
    position: absolute !important;
    top: 100%;
    right: 0;
    width: 100%;
    z-index: 99999 !important;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    max-height: 220px;
    overflow-y: auto;
    box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
    display: none;
}

/* جدول الأصناف داخل مودال إنشاء الفاتورة */
#createInvoiceModal #lineItemsTbody td {
    position: relative;
    overflow: visible !important;
}

#createInvoiceModal #lineItemsTbody tr {
    overflow: visible !important;
}

#createInvoiceModal .item-name {
    position: relative;
}

/* جدول الفواتير الرئيسي */
.page-content > .card .table-responsive {
    overflow-x: auto !important;
    overflow-y: visible !important;
}

.page-content > .card .table-responsive table {
    min-width: 950px;
}

/* Responsive Invoice Page */
@media (max-width: 768px) {

    .page-content {
        padding: 12px;
    }

    .page-content > .card:first-child .row > div {
        width: 100%;
    }

    .page-content > .card:first-child .btn-group {
        display: flex;
        flex-direction: column;
        width: 100%;
    }

    .page-content > .card:first-child .btn-group .btn {
        width: 100%;
    }

    #invoicesPagination {
        overflow-x: auto;
    }

}

/* قائمة البحث عن الأصناف */
.item-search-results {
    position: absolute !important;
    top: 100%;
    right: 0;
    width: 100%;
    z-index: 999999 !important;

    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;

    max-height: 220px;
    overflow-y: auto;

    box-shadow: 0 5px 15px rgba(0, 0, 0, .2);
    display: none;
}

/* خلي صف الصنف يسمح للقائمة بالظهور */
#createInvoiceModal #lineItemsTbody tr {
    overflow: visible !important;
}

#createInvoiceModal #lineItemsTbody td {
    overflow: visible !important;
}

/* خلي مكان البحث هو المرجع للقائمة */
#createInvoiceModal .item-name {
    position: relative;
}

/* خلي المودال نفسه فوق العناصر */
#createInvoiceModal {
    z-index: 1055;
}

/* خلي الـ Dropdown أعلى من عناصر المودال */
#createInvoiceModal .item-search-results {
    z-index: 1065 !important;
}
</style>
@endsection

@section('order')
<button
    class="btn btn-primary"
    onclick="openCreateInvoiceModal()"
    data-bs-toggle="modal"
    data-bs-target="#createInvoiceModal">

    إنشاء فاتورة جديدة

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


<main class="page-content">
            <!-- Filter & Search Toolbar -->
            <div class="card p-3 mb-4 shadow-sm">
                <div class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-start-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="invoiceSearchInput" class="form-control border-end-0" placeholder="ابحث باسم العميل">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="btn-group w-100" role="group">
                            <button type="button" class="btn btn-outline-secondary active" data-filter="all">جميع الفواتير</button>
                            <button type="button" class="btn btn-outline-success" data-filter="sale">فواتير البيع فقط</button>
                            <button type="button" class="btn btn-outline-primary" data-filter="buy">فواتير الشراء فقط</button>
                        </div>
                    </div>
                    <div class="col-md-3 text-md-start text-muted small" id="invoiceCountSummary">
                        عرض الفواتير المسجلة
                    </div>
                </div>
            </div>

            <!-- Invoices Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>التاريخ والوقت</th>
                                <th>العميل / المستشفى</th>
                                <th>نوع الفاتورة</th>
                                <th>الموظف المنشئ</th>
                                <th>رابط البوابة الإلكترونية</th>
                                <th>المجموع الكلي</th>
                                <th class="text-start">الإجراءات</th>
                                <th class="text-start">مشاركه الفاتوره</th>
                                
                            </tr>
                        </thead>
                        <tbody id="invoicesTableBody">
                              @foreach($invoices as $inv)
                            
                            <tr data-type="sale">
                                <td class="fw-bold">#{{ $inv->id }}</td>
                          <td class="small text-secondary">
    {{ $inv->created_at->timezone('Africa/Cairo')->format('Y-m-d') }}
                            </td>
                                <td>
                                    <span class="fw-semibold">{{ $inv->customer->name }}</span>
                                </td>
                                @if ($inv->type == 'sale')
                                    
                                <td>
                                    <span class="badge badge-sale">فاتورة بيع</span>
                                </td>
                                @else
                                <td>
                                    <span class="badge badge-buy">فاتورة شراء</span>
                                </td>
                                @endif
                                <td>
                                    <span class="small"><i class="bi bi-person ms-1"></i>{{ $inv->user->name }}</span>
                                </td>
                                <td>
                               
                                    @if($inv->portal_link)
                                    <a href="{{ $inv->portal_link }}" target="_blank" class="small text-primary text-truncate d-inline-block" style="max-width: 140px;" title="https://portal.moh.gov.iq/inv/1024">
                                        <i class="bi bi-box-arrow-up-left ms-1"></i>رابط البوابة
                                    </a>

                                    @endif

                               
                                </td>
                                <td class="fw-bold text-teal" style="color: var(--primary-color);">
                                    {{ $inv->total }}
                                </td>

                                <td class="text-start">
                                    <button class="btn btn-sm btn-outline-primary ms-1" onclick="viewInvoiceDetails({{ $inv->id }})" title="عرض / طباعة">
                                        <i class="bi bi-receipt"></i> عرض
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="openEditInvoiceModal({{ $inv->id }})" title="تعديل الفاتورة">
                                        <i class="bi bi-pencil"></i> تعديل
                                    </button>
                                </td>
                                <td class="text-start">
<button class="btn btn-sm btn-outline-primary ms-1"
    onclick="copyInvoiceLink({{ $inv->id }})"
    title="نسخ الرابط">
    <i class="bi bi-link-45deg"></i> نسخ الرابط
</button>
<button class="btn btn-success" onclick="shareInvoicePDF({{ $inv->id }})">
    <i class="bi bi-whatsapp"></i>
    مشاركة PDF
</button>
                                </td>

                            </tr>
                  

                            @endforeach 
                        </tbody>
                    </table>
                </div>

             <div id="invoicesPagination" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 p-3 border-top bg-light-subtle">
                     {{ $invoices->links() }} 
             
                </div>
            </div>
        </main>


<div class="modal fade" id="createInvoiceModal" tabindex="-1" aria-labelledby="createInvoiceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createInvoiceModalLabel">
                    <i class="bi bi-receipt text-primary ms-2"></i><span id="createInvoiceModalTitleText">إنشاء فاتورة جديدة</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4">
<form id="createInvoiceForm"
      method="POST"
      action="{{ route('invoice.add') }}"
      data-store-url="{{ route('invoice.add') }}"
      data-update-url="{{ route('invoice.update', ':id') }}">

    @csrf
    
    <input type="hidden" name="id" id="editingInvoiceId">
    <input type="hidden" name="type" id="invoiceTypeHidden">

    <!-- باقي الفورم -->
                    <!-- Top Info Row: Type & Searchable Customer (Compact) -->
                    <div class="row g-2 mb-2 p-2 rounded-2" style="background-color: rgba(13, 148, 136, 0.05); border: 1px solid var(--border-color);">
                        <!-- Invoice Type -->
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold small mb-0">نوع الفاتورة <span class="text-danger">*</span></label>
                                <span class="badge bg-warning-subtle text-dark border small d-none" id="editTypeLockedBadge"><i class="bi bi-lock-fill ms-1"></i>مقفول</span>
                            </div>
                            <select class="form-select form-select-sm" id="invTypeSelect" required="">
                                <option value="" disabled selected> اختيار نوع الفاتوره  </option>
                              
                                <option value="sale">فاتورة بيع </option>
                                <option value="buy">فاتورة شراء </option>
                            </select>
                        </div>

                        <!-- Searchable Customer Selector -->
                        <div class="col-md-6 position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold small mb-0">العميل / المورد <span class="text-danger">*</span></label>
                                <span class="badge bg-warning-subtle text-dark border small d-none" id="editCustLockedBadge"><i class="bi bi-lock-fill ms-1"></i>مقفول</span>
                            </div>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                                <input type="text" class="form-control" id="custSearchInput" placeholder="اكتب الاسم أو الهاتف للبحث..." autocomplete="off">
                            </div>
                            <input type="hidden" name="customer" id="selectedCustomerId" required="">
                            
                            <!-- Search Dropdown Results -->
                            <div id="custSearchResults" class="list-group position-absolute w-100 shadow mt-1 bg-white" style="z-index: 1055; max-height: 200px; overflow-y: auto; display: none;">
                                <!-- Dynamic search matches -->
                            </div>

                            <!-- Selected Customer Badge Display -->
                            <div id="selectedCustomerDisplay" class="mt-1 d-none">
                                <span class="badge bg-primary-subtle text-primary px-2 py-1 d-flex align-items-center justify-content-between small">
                                    <span><i class="bi bi-person-check-fill ms-1"></i> <strong id="selectedCustomerNameText">-</strong></span>
                                    <button type="button" class="btn-close me-2" id="clearCustomerBtn" style="font-size: 0.6rem;" onclick="clearSelectedCustomer()"></button>
                                </span>
                            </div>
                        </div>

                        <!-- Current Logged-in Staff -->
    
                    </div>

                    <!-- TWO COMPACT PRICE BOXES (Customer-Specific Last Sale & Buy Price) -->
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <div class="card p-2 border-success-subtle bg-success-subtle bg-opacity-25 text-center">
                                <div class="small text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-tag-fill text-success ms-1"></i><strong>آخر سعر بيع لهذا العميل</strong>
                                </div>
                                <h5 class="fw-bold text-success mb-0 mt-1" id="boxLastSalePrice">-- د.ع</h5>
                                <div class="small text-muted" style="font-size: 0.75rem;" id="boxLastSaleContext">حدد العميل و الصنف</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card p-2 border-primary-subtle bg-primary-subtle bg-opacity-25 text-center">
                                <div class="small text-muted" style="font-size: 0.8rem;">
                                    <i class="bi bi-cart-check-fill text-primary ms-1"></i><strong>آخر سعر شراء تم من هذا العميل / المورد</strong>
                                </div>
                                <h5 class="fw-bold text-primary mb-0 mt-1" id="boxLastBuyPrice">-- د.ع</h5>
                                <div class="small text-muted" style="font-size: 0.75rem;" id="boxLastBuyContext">حدد العميل و الصنف</div>
                            </div>
                        </div>
                    </div>

                                <!-- Line Items Table (details of invoices) -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-list-columns-reverse text-primary ms-1"></i>
                            أصناف الفاتورة 
                        </h6>
                  <button type="button" class="btn btn-sm btn-outline-primary" id="addInvoiceRowBtn" disabled>
    <i class="bi bi-plus-lg ms-1"></i>إضافة صنف
</button>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered align-middle" id="lineItemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40%;">اسم الصنف <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">سعر الصنف </th>
                                    <th style="width: 13%;">الكمية (أدنى 1)</th>
                                    <th style="width: 14%;">الخصم </th>
                                    <th style="width: 14%;"> الاجمالي </th>
                                    <th style="width: 4%;"></th>
                                </tr>
                            </thead>
                            <tbody id="lineItemsTbody">
                                <!-- Dynamic item rows added via JS -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Portal Link & Grand Total Summary -->
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-link-45deg text-primary ms-1"></i>رابط البوابة الإلكترونية (Portal Link - اختياري)
                            </label>
                            <input type="url" name="portal_link" class="form-control" id="invPortalLink" placeholder="مثال: https://portal.health.iq/inv/1001">
                            <div class="form-text small text-muted">يمكنك إضافة رابط إلكتروني خارجي للتحقق من الفاتورة أو تتبعها.</div>
                        </div>
                        <div class="col-md-6">
                            <div class="card p-3 bg-light border">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">إجمالي كمية الاصناف:</span>
                                    <span class="fw-bold" id="invSummaryItemCount">0</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-secondary small">إجمالي الخصومات:</span>
                                    <span class="fw-bold text-danger" id="invSummaryDiscount">0 د.ع</span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h6 mb-0 fw-bold">المجموع الكلي النهائي:</span>
                                    <span class="h4 mb-0 fw-bold text-teal" style="color: var(--primary-color);" id="invSummaryGrandTotal">0 د.ع</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary px-4" id="saveInvoiceSubmitBtn">
                            <i class="bi bi-check2-circle ms-1"></i>حفظ وإصدار الفاتورة
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="viewInvoiceModal" tabindex="-1" aria-labelledby="viewInvoiceModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header no-print">
                <h5 class="modal-title fw-bold" id="viewInvoiceModalLabel">
                    <i class="bi bi-file-earmark-medical text-primary ms-2"></i>تفاصيل الفاتورة وإيصال الطباعة
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4" id="invoicePrintArea">
                <!-- Header Branding -->
                <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded bg-teal text-white p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: var(--primary-color);">
                                <i class="bi bi-hospital fs-4"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-0">MED LINK</h3>
                                <span class="small text-muted">نظام إدارة المخازن</span>
                            </div>
                        </div>
                 
                    </div>
                    <div class="text-start">
                        <h3 class="fw-bold text-secondary mb-1" id="viewInvIdText">INV-#1024</h3>
                        <div id="viewInvTypeBadge" class="mb-2"><span class="badge badge-sale px-3 py-2 fs-6">فاتورة بيع</span></div>
                        <div class="small text-muted">التاريخ: <strong id="viewInvDateText">2026-10-26 14:30</strong></div>
                        <div class="small text-muted">الموظف المنشئ: <span id="viewInvUserText">د. سارة جنكينز</span></div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="row mb-4">
                    <div class="col-7">
                        <span class="text-uppercase small fw-bold text-muted d-block">الجهة / العميل:</span>
                        <h5 class="fw-bold mb-1" id="viewCustomerNameText">مستشفى الأمل التخصصي</h5>
                        <div class="small text-secondary" id="viewCustomerAddressText">بغداد - الكرخ، شارع الكندي</div>
                        <div class="small text-secondary" id="viewCustomerPhoneText">هاتف: 07701234567</div>
                    </div>
                    <div class="col-5 text-start">
                        <span class="text-uppercase small fw-bold text-muted d-block">تفاصيل الفاتورة:</span>
                        <div id="viewPortalLinkBox" class="small mt-1">
                            رابط البوابة: <a href="https://portal.moh.gov.iq/inv/1024" target="_blank" id="viewPortalLinkAnchor" class="fw-bold text-primary text-truncate d-inline-block" style="max-width: 200px;">https://portal.moh.gov.iq/inv/1024</a>
                        </div>
                    </div>
                </div>

                <!-- Products Table in Invoice -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 45%;">اسم الدواء / المادة الطبية</th>
                                <th class="text-start" style="width: 15%;">سعر المفرد</th>
                                <th class="text-center" style="width: 10%;">الكمية</th>
                                <th class="text-start" style="width: 10%;">الخصم</th>
                                <th class="text-start" style="width: 15%;">المجموع الفرعي</th>
                            </tr>
                        </thead>
                        <tbody id="viewInvoiceItemsTbody">
        <tr>
            <td class="text-center">1</td>
            <td class="fw-semibold">باراسيتامول 500 ملغم أقراص (علبة 20)</td>
            <td class="text-start">12,500 د.ع</td>
            <td class="text-center">100</td>
            <td class="text-start text-danger">0 د.ع</td>
            <td class="text-start fw-bold">1,250,000 د.ع</td>
        </tr>
    </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-start fs-6">المجموع الكلي الصافي:</th>
                                <th class="text-start fs-5 text-teal" style="color: var(--primary-color);" id="viewInvTotalText">1,250,000 د.ع</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex justify-content-between text-muted small pt-3 border-top">
                    <div>الرقم المرجعي الإلكتروني: <span id="viewInvInternalId">ID #1024</span></div>
                    <div>التوقيع والختم المعتمد: _______________________</div>
                </div>
            </div>
            <div class="modal-footer no-print">
             <form method="post" action="{{ Route('invoice.delete') }}">
                    @method('DELETE')
                    @csrf
                    <input type="number" name="id" id="delete_id" hidden>

                 <button type="submit" class="btn btn-outline-danger ms-auto" onclick="confirm('هل انت متاكد من اجراء هذه العمليه؟')">
                     <i class="bi bi-trash ms-1"></i>حذف الفاتورة
                    </button>
                </form>
             
                <button type="button" class="btn btn-outline-secondary" id="editCurrentInvoiceBtn" onclick="openEditInvoiceModal(activeViewingInvoiceId)">
                    <i class="bi bi-pencil ms-1"></i>تعديل الفاتورة
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <button type="button" class="btn btn-primary" onclick="printSpecificElement('invoicePrintArea')">
                    <i class="bi bi-printer ms-1"></i>طباعة الفاتورة والمواد
                </button>
            </div>
        </div>
    </div>
</div>




@endsection


@section('js')

<script>

    const INVOICE_DRAFT_KEY = 'medlink_invoice_draft';

function saveInvoiceDraft() {

    const invoiceType = document.getElementById('invTypeSelect').value;

    const customerId = document.getElementById('selectedCustomerId').value;

    const customerName = document.getElementById('selectedCustomerNameText').textContent;

    const portalLink = document.getElementById('invPortalLink').value;

    const items = [];

    lineItemsTbody.querySelectorAll('tr').forEach(row => {

        items.push({
            item_id: row.querySelector('.item-id').value,
            name: row.querySelector('.item-name').value,
            price: row.querySelector('.item-price').value,
            qty: row.querySelector('.item-qty').value,
            discount: row.querySelector('.item-discount').value,
            stock: row.dataset.stock ?? null,
            oldQty: row.dataset.oldQty ?? 0
        });

    });

    const draft = {
        type: invoiceType,
        customer_id: customerId,
        customer_name: customerName,
        portal_link: portalLink,
        items: items,
        saved_at: new Date().toISOString()
    };

    const hasContent =
    customerId ||
    portalLink.trim() ||
    items.some(item =>
        item.item_id ||
        item.name.trim() ||
        Number(item.price) > 0 ||
        Number(item.discount) > 0 ||
        Number(item.qty) > 1
    );

if (!hasContent) {
    deleteInvoiceDraft();
    return;
}
    localStorage.setItem(INVOICE_DRAFT_KEY, JSON.stringify(draft));

}

function getInvoiceDraft() {

    const draft = localStorage.getItem(INVOICE_DRAFT_KEY);

    if (!draft) {
        return null;
    }

    try {

        return JSON.parse(draft);

    } catch (error) {

        console.error('Invoice Draft Error:', error);

        localStorage.removeItem(INVOICE_DRAFT_KEY);

        return null;

    }

}
function restoreInvoiceDraft(draft) {
    isRestoringInvoiceDraft = true;

    document.getElementById('invTypeSelect').value = draft.type || '';
    document.getElementById('invoiceTypeHidden').value = draft.type || '';

    document.getElementById('selectedCustomerId').value = draft.customer_id || '';
    document.getElementById('selectedCustomerNameText').textContent = draft.customer_name || '-';

    document.getElementById('selectedCustomerDisplay').classList.toggle(
        'd-none',
        !draft.customer_id
    );

    document.getElementById('invPortalLink').value = draft.portal_link || '';

    lineItemsTbody.innerHTML = '';

    addInvoiceRowBtn.disabled = !['sale', 'buy'].includes(draft.type);

    (draft.items || []).forEach(item => {
        addInvoiceRow();

        const row = lineItemsTbody.lastElementChild;

        row.querySelector('.item-id').value = item.item_id || '';
        row.querySelector('.item-name').value = item.name || '';
        row.querySelector('.item-price').value = item.price ?? 0;
        row.querySelector('.item-qty').value = item.qty ?? 1;
        row.querySelector('.item-discount').value = item.discount ?? 0;

        row.dataset.stock = item.stock ?? '';
        row.dataset.oldQty = item.oldQty ?? 0;

        calculateRowTotal(row);
        loadLastPrices(row);
    });

    updateInvoiceSummary();

    isRestoringInvoiceDraft = false;
}
function openCreateInvoiceModal() {
    resetInvoiceModal();

    const draft = getInvoiceDraft();

    if (!draft) {
        return;
    }

    const restore = confirm(
        'يوجد فاتورة غير مكتملة محفوظة. هل تريد استرجاعها؟'
    );

    if (restore) {
        restoreInvoiceDraft(draft);
    } else {
        deleteInvoiceDraft();
    }
}

function deleteInvoiceDraft() {

    localStorage.removeItem(INVOICE_DRAFT_KEY);

}

let invoiceDraftTimer = null;
let isRestoringInvoiceDraft = false;

function scheduleInvoiceDraftSave() {

    if (isRestoringInvoiceDraft) return;

    // لو بنعدل فاتورة موجودة، مش هنحفظها كـ Draft
    if (document.getElementById('editingInvoiceId').value) return;

    clearTimeout(invoiceDraftTimer);

    invoiceDraftTimer = setTimeout(() => {
        saveInvoiceDraft();
    }, 300);
}
const invoiceForm = document.getElementById('createInvoiceForm');

invoiceForm.addEventListener('input', function (e) {

    if (
        e.target.id === 'custSearchInput' ||
        e.target.classList.contains('item-search-results')
    ) {
        return;
    }

    scheduleInvoiceDraftSave();

});

invoiceForm.addEventListener('change', function () {

    scheduleInvoiceDraftSave();

});

   function resetInvoiceModal() {
       const form = document.getElementById('createInvoiceForm');
       document.getElementById('editingInvoiceId').value = '';

    form.reset();

    setInvoiceFormMode('create');

    document.getElementById('editingInvoiceId').value = '';

    document.getElementById('invoiceTypeHidden').value = '';

    document.getElementById('createInvoiceModalTitleText').textContent =
        'إنشاء فاتورة جديدة';

    document.getElementById('invTypeSelect').disabled = false;
    document.getElementById('custSearchInput').disabled = false;
    document.getElementById('clearCustomerBtn').disabled = false;

    document.getElementById('editTypeLockedBadge').classList.add('d-none');
    document.getElementById('editCustLockedBadge').classList.add('d-none');

    selectedCustomerId.value = '';
    selectedCustomerDisplay.classList.add('d-none');

    custSearchResults.style.display = 'none';

    lineItemsTbody.innerHTML = '';

    addInvoiceRowBtn.disabled = true;

    document.getElementById('custSearchInput').value = '';

document.getElementById('boxLastSalePrice').textContent = '-- د.ع';
document.getElementById('boxLastBuyPrice').textContent = '-- د.ع';

document.getElementById('boxLastSaleContext').textContent = 'حدد العميل والصنف';
document.getElementById('boxLastBuyContext').textContent = 'حدد العميل والصنف';

    updateInvoiceSummary();
}
async function openEditInvoiceModal(id) {

    
    try {
        
        const response = await fetch(`/invoices/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) {
            throw new Error('Failed to fetch invoice');
        }
        
        const result = await response.json();
        
        const invoice = result.data;
        
        setInvoiceFormMode('edit', invoice.id);
        
        document.getElementById('invoiceTypeHidden').value = invoice.type;
        document.getElementById('editingInvoiceId').value =  invoice.id;

        // 1. تحديد وضع التعديل
        document.getElementById('editingInvoiceId').value = invoice.id;

        document.getElementById('createInvoiceModalTitleText').textContent =
            `تعديل الفاتورة #${invoice.id}`;

        // 2. بيانات الفاتورة الأساسية
        document.getElementById('invTypeSelect').value = invoice.type;

        // 3. بيانات العميل
        selectedCustomerId.value = invoice.customer_id;

        selectedCustomerNameText.textContent =
            invoice.customer?.name ?? '-';

        selectedCustomerDisplay.classList.remove('d-none');

        // 4. رابط البوابة
        document.getElementById('invPortalLink').value =
            invoice.portal_link ?? '';

        // 5. تفريغ الأصناف القديمة
        lineItemsTbody.innerHTML = '';

        // 6. إضافة أصناف الفاتورة من الـ API
        invoice.d_invoice.forEach(detail => {

            addInvoiceRow();

            let row = lineItemsTbody.lastElementChild;

            row.querySelector('.item-id').value = detail.item_id;

            row.querySelector('.item-name').value =
                detail.items?.title ?? '';

            row.querySelector('.item-name').setCustomValidity('');

            row.querySelector('.item-price').value = detail.price;

            row.querySelector('.item-qty').value = detail.qty;

            row.querySelector('.item-discount').value = detail.discount;

          // المخزون الحالي + الكمية القديمة الموجودة في الفاتورة
let currentStock = Number(detail.items?.qty ?? 0);
let oldQty = Number(detail.qty);

row.dataset.stock = currentStock;
row.dataset.oldQty = oldQty;

if (invoice.type === 'sale') {
    row.querySelector('.item-qty').max = currentStock + oldQty;
}
            calculateRowTotal(row);

        });

        // 7. تحديث الإجماليات
        updateInvoiceSummary();

        // 8. تفعيل زر إضافة صنف
        addInvoiceRowBtn.disabled = false;

           document.getElementById('invTypeSelect').disabled = true;
    document.getElementById('custSearchInput').disabled = true;
    document.getElementById('clearCustomerBtn').disabled = true;

    document.getElementById('editTypeLockedBadge').classList.remove('d-none');
    document.getElementById('editCustLockedBadge').classList.remove('d-none');


        // 9. فتح الـ Modal
 // إغلاق نافذة عرض الفاتورة أولاً
const viewModalElement = document.getElementById('viewInvoiceModal');

const viewModal = bootstrap.Modal.getInstance(viewModalElement);

if (viewModal && viewModalElement.classList.contains('show')) {

    viewModalElement.addEventListener('hidden.bs.modal', function openEditAfterClose() {

        viewModalElement.removeEventListener('hidden.bs.modal', openEditAfterClose);

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('createInvoiceModal')
        ).show();

    }, { once: true });

    viewModal.hide();

} else {

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('createInvoiceModal')
    ).show();

}
    } catch (error) {

        console.error('Edit Invoice Error:', error);

        alert('حدث خطأ أثناء تحميل بيانات الفاتورة');

    }

}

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

function formatDate(date) {
    let d = new Date(date);

    return new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Africa/Cairo',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
    }).format(d);
}

let searchInput = document.getElementById('invoiceSearchInput');

let filterButtons = document.querySelectorAll('[data-filter]');

let tableBody = document.getElementById('invoicesTableBody');

let pagination = document.getElementById('invoicesPagination');

let currentType = 'all';

let timer;

function searchInvoices(url = null) {

    let params = new URLSearchParams();

    params.append('search', searchInput.value);
    params.append('type', currentType);

    let fetchUrl = url || `{{ route('invoices.all') }}?${params.toString()}`;

    fetch(fetchUrl, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    .then(response => response.json())

    .then(data => {

        let html = '';

        data.invoices.forEach(inv => {

            html += `
                <tr data-type="${inv.type}">

                    <td class="fw-bold">#${inv.id}</td>

                    <td class="small text-secondary">
                        ${formatDate(inv.created_at)}
                    </td>

                    <td>
                        <span class="fw-semibold">
                            ${inv.customer.name}
                        </span>
                    </td>

                    <td>
                        ${inv.type == 'sale'
                            ? '<span class="badge badge-sale">فاتورة بيع</span>'
                            : '<span class="badge badge-buy">فاتورة شراء</span>'
                        }
                    </td>

                    <td>
                        <span class="small">
                            <i class="bi bi-person ms-1"></i>
                            ${inv.user.name}
                        </span>
                    </td>

                    <td>
                        ${inv.portal_link
                            ? `<a href="${inv.portal_link}" target="_blank" class="small text-primary">رابط البوابة</a>`
                            : ''
                        }
                    </td>

                    <td class="fw-bold" style="color: var(--primary-color);">
                        ${inv.total}
                    </td>

                    <td class="text-start">
                            <button class="btn btn-sm btn-outline-primary ms-1" onclick="viewInvoiceDetails(${inv.id})" title="عرض / طباعة">
                                        <i class="bi bi-receipt"></i> عرض
                                </button>

<button class="btn btn-sm btn-outline-secondary"
        onclick="openEditInvoiceModal(${inv.id})">
    <i class="bi bi-pencil"></i> تعديل
</button>
                    </td>


                    
                    <td class="text-start">
<button class="btn btn-sm btn-outline-primary ms-1"
    onclick="copyInvoiceLink(${inv.id})"
    title="نسخ الرابط">
    <i class="bi bi-link-45deg"></i> نسخ الرابط
</button>
<button class="btn btn-success">
    <i class="bi bi-whatsapp"></i>
    مشاركة PDF
</button>

                    </td>
                </tr>
            `;

        });

        if (data.invoices.length == 0) {

            html = `
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        لا توجد فواتير
                    </td>
                </tr>
            `;

        }

        tableBody.innerHTML = html;

        pagination.innerHTML = data.links;

    })

    .catch(error => console.log(error));

}

// Search while typing

searchInput.addEventListener('input', function () {

    clearTimeout(timer);

    timer = setTimeout(() => {

        searchInvoices();

    }, 500);

});


// Filter by invoice type

filterButtons.forEach(button => {

    button.addEventListener('click', function () {

        filterButtons.forEach(btn => {
            btn.classList.remove('active');
        });

        this.classList.add('active');

        currentType = this.dataset.filter;

        searchInvoices();

    });

});


// Pagination without reload

pagination.addEventListener('click', function (e) {

    let link = e.target.closest('a');

    if (!link) return;

    e.preventDefault();

    searchInvoices(link.href);

});



let custSearchInput = document.getElementById('custSearchInput');
let invoiceTypeSelect = document.getElementById('invTypeSelect');

invoiceTypeSelect.addEventListener('keydown', function(e) {

    if (e.key === 'Enter') {

        e.preventDefault();

        if (!['sale', 'buy'].includes(this.value)) {
            return;
        }

        custSearchInput.focus();

    }

});
let custSearchResults = document.getElementById('custSearchResults');

let selectedCustomerId = document.getElementById('selectedCustomerId');
let selectedCustomerDisplay = document.getElementById('selectedCustomerDisplay');
let selectedCustomerNameText = document.getElementById('selectedCustomerNameText');

let customerTimer;

custSearchInput.addEventListener('input', function () {

    clearTimeout(customerTimer);

    let search = this.value.trim();

    if (search.length < 2) {
        custSearchResults.style.display = 'none';
        return;
    }

    customerTimer = setTimeout(() => {

        fetch(`{{ route('customers.search') }}?search=${encodeURIComponent(search)}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('HTTP Error: ' + response.status);
            }

            return response.json();
        })
        .then(result => {

            let html = '';

            result.data.forEach(customer => {

                html += `
                    <button type="button"
                        class="list-group-item list-group-item-action customer-result"
                        data-id="${customer.id}"
                        data-name="${encodeURIComponent(customer.name)}">
                        ${customer.name}
                    </button>
                `;

            });

            if (!html) {
                html = `
                    <div class="list-group-item text-muted text-center">
                        لا توجد نتائج
                    </div>
                `;
            }

            custSearchResults.innerHTML = html;
            custSearchResults.style.display = 'block';

        })
        .catch(error => {
            console.error('Customers API Error:', error);
            custSearchResults.innerHTML = `
                <div class="list-group-item text-danger text-center">
                    حدث خطأ أثناء تحميل العملاء
                </div>
            `;
            custSearchResults.style.display = 'block';
        });

    }, 300);

});

custSearchInput.addEventListener('keydown', function(e) {

    let results = [...custSearchResults.querySelectorAll('.customer-result')];

    let activeIndex = results.findIndex(button =>
        button.classList.contains('keyboard-active')
    );

    if (e.key === 'Enter') {
        e.preventDefault();

        // لو فيه نتائج بحث، اختار النتيجة المحددة أو أول نتيجة
        if (results.length > 0 && custSearchResults.offsetParent !== null) {
            results[activeIndex !== -1 ? activeIndex : 0].click();
            return;
        }

        // لو العميل متحدد بالفعل، انتقل لخانة الصنف
        if (selectedCustomerId.value) {

            let emptyRow = [...lineItemsTbody.querySelectorAll('tr')]
                .find(row => !row.querySelector('.item-id').value);

            if (!emptyRow) {
                addInvoiceRow();
                emptyRow = lineItemsTbody.lastElementChild;
            }

            emptyRow.querySelector('.item-name').focus();
        }

        return;
    }

    if (!results.length || custSearchResults.offsetParent === null) {
        return;
    }

    if (e.key === 'ArrowDown') {
        e.preventDefault();

        activeIndex = (activeIndex + 1) % results.length;

    } else if (e.key === 'ArrowUp') {
        e.preventDefault();

        activeIndex = activeIndex <= 0
            ? results.length - 1
            : activeIndex - 1;

    } else if (e.key === 'Escape') {
        custSearchResults.style.display = 'none';
        return;

    } else {
        return;
    }

    results.forEach(button => {
        button.classList.remove('keyboard-active');
    });

    results[activeIndex].classList.add('keyboard-active');
    results[activeIndex].scrollIntoView({
        block: 'nearest'
    });
});

custSearchResults.addEventListener('click', function(e) {

    let button = e.target.closest('.customer-result');

    if (!button) return;

    let id = button.dataset.id;
    let name = decodeURIComponent(button.dataset.name);

    selectCustomer(id, name);

});

function selectCustomer(id, name) {

    selectedCustomerId.value = id;

    selectedCustomerNameText.textContent = name;

    selectedCustomerDisplay.classList.remove('d-none');

    custSearchResults.style.display = 'none';

    custSearchInput.value = '';

    lineItemsTbody.querySelectorAll('tr').forEach(row => {

        if (row.querySelector('.item-id').value) {
            loadLastPrices(row);
        }

    });

    scheduleInvoiceDraftSave();

    // الانتقال لخانة الصنف
    setTimeout(() => {

        let emptyRow = [...lineItemsTbody.querySelectorAll('tr')]
            .find(row => !row.querySelector('.item-id').value);

        if (!emptyRow) {

            addInvoiceRow();

            emptyRow = lineItemsTbody.lastElementChild;

        }

        if (emptyRow) {
            emptyRow.querySelector('.item-name').focus();
        }

    }, 100);

}
function clearSelectedCustomer() {

    selectedCustomerId.value = '';

    selectedCustomerNameText.textContent = '-';

    selectedCustomerDisplay.classList.add('d-none');

    document.getElementById('boxLastSalePrice').textContent = '-- د.ع';
    document.getElementById('boxLastBuyPrice').textContent = '-- د.ع';

    document.getElementById('boxLastSaleContext').textContent = 'حدد العميل والصنف';
    document.getElementById('boxLastBuyContext').textContent = 'حدد العميل والصنف';
scheduleInvoiceDraftSave();
}
</script>

<script>
 let lineItemsTbody = document.getElementById('lineItemsTbody');

let addInvoiceRowBtn = document.getElementById('addInvoiceRowBtn');

let rowIndex = 0;

document.addEventListener('input', function(e) {
    if (e.target.classList.contains('item-name')) {
        const row = e.target.closest('tr');

        row.querySelector('.item-id').value = '';

        row.querySelector('.item-name').setCustomValidity(
            'يجب اختيار صنف من قائمة الأصناف'
        );
    }
});

function addInvoiceRow() {
if (!['sale', 'buy'].includes(invoiceTypeSelect.value)) {
    return;
}

    let row = document.createElement('tr');

    row.dataset.index = rowIndex++;

 row.innerHTML = `
    <td class="position-relative">

        <input type="hidden"
            class="item-id"
            name="items[${row.dataset.index}][item_id]">

        <input type="text"
            class="form-control form-control-sm item-name"
            placeholder="ابحث عن الصنف..."
            autocomplete="off">

  <div class="item-search-results list-group shadow bg-white">
</div>

    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm item-price"
            name="items[${row.dataset.index}][price]"
            min="0"
            step="0.01"
            value="">
    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm item-qty"
            name="items[${row.dataset.index}][qty]"
            min="1"
            value="">
    </td>

    <td>
        <input type="number"
            class="form-control form-control-sm item-discount"
            name="items[${row.dataset.index}][discount]"
            min="0"
            max="100"
            step="0.01"
            value="">
    </td>

    <td>
        <input type="text"
            class="form-control form-control-sm item-total"
            value="0.00"
            readonly>
    </td>

    <td>
        <button type="button"
            class="btn btn-sm btn-outline-danger delete-item-row">
            <i class="bi bi-trash"></i>
        </button>
    </td>
`;
    lineItemsTbody.appendChild(row);
    scheduleInvoiceDraftSave();
    updateInvoiceSummary();

}

lineItemsTbody.addEventListener('input', function(e) {

    if (!e.target.classList.contains('item-name')) return;

    let input = e.target;
    let row = input.closest('tr');
    let resultsBox = row.querySelector('.item-search-results');

    let search = input.value.trim();

    clearTimeout(itemSearchTimers.get(input));

    if (search.length < 2) {
        resultsBox.style.display = 'none';
        return;
    }

    let timer = setTimeout(() => {

        let type = invoiceTypeSelect.value;

        fetch(`{{ route('items.search') }}?search=${encodeURIComponent(search)}&type=${type}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })

        .then(response => response.json())

        .then(result => {

            let html = '';

            result.data.forEach(item => {

                html += `
                    <button type="button"
                        class="list-group-item list-group-item-action item-result"
                        data-id="${item.id}"
                        data-title="${escapeHTML(item.title)}"
                        data-stock="${item.qty}">
                        ${escapeHTML(item.title)}
                        <small class="text-muted">
                            (المتاح: ${item.qty})
                        </small>
                    </button>
                `;

            });

            if (!html) {
                html = `
                    <div class="list-group-item text-muted text-center">
                        لا توجد أصناف
                    </div>
                `;
            }

            resultsBox.innerHTML = html;
            resultsBox.style.display = 'block';

        })

        .catch(error => {
            console.error('Items Search Error:', error);
        });

    }, 300);

    itemSearchTimers.set(input, timer);

});

// Add Row

addInvoiceRowBtn.addEventListener('click', function () {

    addInvoiceRow();

});


// Search Items
let itemSearchTimers = new WeakMap();

lineItemsTbody.addEventListener('click', function (e) {

    let button = e.target.closest('.delete-item-row');

    if (!button) return;

    e.preventDefault();
    e.stopImmediatePropagation();

    let rows = lineItemsTbody.querySelectorAll('tr');

    if (rows.length <= 1) {
        alert('لا يمكن حذف آخر صنف في الفاتورة');
        return;
    }

    button.closest('tr').remove();

    updateInvoiceSummary();

    scheduleInvoiceDraftSave();

});
// Select Item + Prevent Duplicate

lineItemsTbody.addEventListener('click', function(e) {

    let button = e.target.closest('.item-result');

    if (!button) return;

    let row = button.closest('tr');

    let itemId = button.dataset.id;

    let exists = [...lineItemsTbody.querySelectorAll('.item-id')]
        .some(input =>
            input.value == itemId &&
            input.closest('tr') !== row
        );

    if (exists) {
        alert('الصنف ده موجود بالفعل في الفاتورة');
        row.querySelector('.item-search-results').style.display = 'none';
        return;
    }

    let stock = Number(button.dataset.stock);

    let invoiceType = document.getElementById('invTypeSelect').value;

    row.querySelector('.item-id').value = itemId;
    row.querySelector('.item-name').value = button.dataset.title;
    row.querySelector('.item-name').setCustomValidity('');

    row.dataset.stock = stock;
    
    row.dataset.oldQty = 0;

    let qtyInput = row.querySelector('.item-qty');

    if (invoiceType === 'sale') {

        qtyInput.max = stock;

        if (Number(qtyInput.value) > stock) {
            qtyInput.value = stock;
        }

    } else {

        qtyInput.removeAttribute('max');

    }

    row.querySelector('.item-search-results').style.display = 'none';

    calculateRowTotal(row);

    loadLastPrices(row);
    scheduleInvoiceDraftSave();

});

// Calculate Row Total

function calculateRowTotal(row) {

    let price = parseFloat(row.querySelector('.item-price').value) || 0;
    let qty = parseFloat(row.querySelector('.item-qty').value) || 0;
    let discount = parseFloat(row.querySelector('.item-discount').value) || 0;

    discount = Math.min(Math.max(discount, 0), 100);

    let subtotal = price * qty;
    let discountAmount = subtotal * (discount / 100);
    let total = subtotal - discountAmount;

    row.querySelector('.item-total').value = total.toFixed(2);

    updateInvoiceSummary();
}

// Listen For Price, Quantity & Discount

lineItemsTbody.addEventListener('input', function (e) {

    if (
        e.target.classList.contains('item-price') ||
        e.target.classList.contains('item-qty') ||
        e.target.classList.contains('item-discount')
    ) {

        let row = e.target.closest('tr');

        if (e.target.classList.contains('item-qty')) {

            let invoiceType = document.getElementById('invTypeSelect').value;

if (invoiceType === 'sale' && row.dataset.stock !== undefined) {

    let stock = Number(row.dataset.stock);
    let oldQty = Number(row.dataset.oldQty || 0);
    let maxQty = stock + oldQty;
    let qty = Number(e.target.value);

    if (qty > maxQty) {

        e.target.value = maxQty;

        alert(`الكمية المطلوبة أكبر من المتاح في المخزن (${maxQty})`);

    }

}      
}

        calculateRowTotal(row);

    }

});


lineItemsTbody.addEventListener('keydown', function(e) {

// لما تدوس Enter في خانة الخصم
if (e.key === 'Enter' && e.target.classList.contains('item-discount')) {

    e.preventDefault();

    document.getElementById('addInvoiceRowBtn').click();

    setTimeout(() => {
        let rows = lineItemsTbody.querySelectorAll('tr');
        let lastRow = rows[rows.length - 1];

        lastRow.querySelector('.item-name').focus();
    }, 100);

    return;
}

// كمل البحث عن الأصناف بشكل طبيعي
if (!e.target.classList.contains('item-name')) return;

    let row = e.target.closest('tr');
    let resultsBox = row.querySelector('.item-search-results');

    let results = [...resultsBox.querySelectorAll('.item-result')];

    let activeIndex = results.findIndex(button =>
        button.classList.contains('keyboard-active')
    );

    // Arrow Down
    if (e.key === 'ArrowDown' && resultsBox.style.display === 'block') {

        e.preventDefault();

        activeIndex++;

        if (activeIndex >= results.length) {
            activeIndex = 0;
        }

        results.forEach(button =>
            button.classList.remove('keyboard-active')
        );

        if (results.length) {
            results[activeIndex].classList.add('keyboard-active');
            results[activeIndex].scrollIntoView({
                block: 'nearest'
            });
        }

        return;
    }

    if (e.key === 'Enter' && e.target.classList.contains('item-discount')) {

    e.preventDefault();

    document.getElementById('addInvoiceRowBtn').click();

    setTimeout(() => {

        let rows = lineItemsTbody.querySelectorAll('tr');
        let lastRow = rows[rows.length - 1];

        lastRow.querySelector('.item-name').focus();

    }, 50);

    return;
}
    // Arrow Up
    if (e.key === 'ArrowUp' && resultsBox.style.display === 'block') {

        e.preventDefault();

        activeIndex--;

        if (activeIndex < 0) {
            activeIndex = results.length - 1;
        }

        results.forEach(button =>
            button.classList.remove('keyboard-active')
        );

        if (results.length) {
            results[activeIndex].classList.add('keyboard-active');
            results[activeIndex].scrollIntoView({
                block: 'nearest'
            });
        }

        return;
    }

    // Enter - Select Item
if (e.key === 'Enter' && activeIndex !== -1) {

    e.preventDefault();
    e.stopImmediatePropagation();

    results[activeIndex].click();

    setTimeout(() => {
        row.querySelector('.item-price').focus();
    }, 50);

    return;
}


    // Escape
    if (e.key === 'Escape') {

        resultsBox.style.display = 'none';

        return;
    }

});

lineItemsTbody.addEventListener('keydown', function(e) {

    if (e.key !== 'Enter' || e.target.classList.contains('item-name')) return;

    let inputs = [...e.target.closest('tr').querySelectorAll(
        'input:not([type="hidden"]):not([readonly]), select, button'
    )].filter(el => !el.disabled && el.offsetParent !== null);

    let currentIndex = inputs.indexOf(e.target);

    if (currentIndex === -1) return;

    e.preventDefault();

    if (currentIndex < inputs.length - 1) {
        inputs[currentIndex + 1].focus();
    } else {
        document.getElementById('addInvoiceRowBtn').click();

        setTimeout(() => {
            let rows = lineItemsTbody.querySelectorAll('tr');
            let lastRow = rows[rows.length - 1];

            lastRow.querySelector('.item-name').focus();
        }, 50);
    }
});
// Update Summary

function updateInvoiceSummary() {

    let itemCount = 0;
    let totalDiscount = 0;
    let grandTotal = 0;

    lineItemsTbody.querySelectorAll('tr').forEach(row => {

        let price = parseFloat(row.querySelector('.item-price').value) || 0;
        let qty = parseFloat(row.querySelector('.item-qty').value) || 0;
        let discount = parseFloat(row.querySelector('.item-discount').value) || 0;

        discount = Math.min(Math.max(discount, 0), 100);

        let subtotal = price * qty;
        let discountAmount = subtotal * (discount / 100);
        let total = subtotal - discountAmount;

        if (row.querySelector('.item-id').value) {
            itemCount += qty;
        }

        totalDiscount += discountAmount;
        grandTotal += total;
    });

    document.getElementById('invSummaryItemCount').textContent = itemCount;
    document.getElementById('invSummaryDiscount').textContent = totalDiscount.toFixed(2);
    document.getElementById('invSummaryGrandTotal').textContent = grandTotal.toFixed(2);
}
// Add First Row Automatically

document.getElementById('createInvoiceModal').addEventListener('shown.bs.modal', function () {

    if (
        ['sale', 'buy'].includes(invoiceTypeSelect.value) &&
        lineItemsTbody.children.length === 0
    ) {
        addInvoiceRow();
    }

});

document.getElementById('saveInvoiceSubmitBtn').addEventListener('click', function(e) {

    let rows = lineItemsTbody.querySelectorAll('tr');

    for (let row of rows) {

        let itemName = row.querySelector('.item-name');
        let itemId = row.querySelector('.item-id');

        if (!itemId.value) {

            e.preventDefault();
            e.stopImmediatePropagation();

            itemName.setCustomValidity('يجب اختيار الصنف من القائمة وليس كتابة اسمه فقط');

            itemName.reportValidity();

            itemName.focus();

            return;
        }

    }

}, true);

document.getElementById('createInvoiceForm').addEventListener('submit', function(e) {

    let invoiceType = document.getElementById('invTypeSelect').value;
    let customerId = document.getElementById('selectedCustomerId').value;

    if (!['sale', 'buy'].includes(invoiceType)) {

        e.preventDefault();

        alert('من فضلك اختر نوع الفاتورة');

        document.getElementById('invTypeSelect').focus();

        return;
    }

    if (!customerId) {

        e.preventDefault();

        alert('من فضلك اختر العميل أو المورد');

        document.getElementById('custSearchInput').focus();

        return;
    }

    let rows = lineItemsTbody.querySelectorAll('tr');

    if (rows.length === 0) {

        e.preventDefault();

        alert('يجب إضافة صنف واحد على الأقل للفاتورة');

        return;
    }

    for (let row of rows) {

        let itemId = row.querySelector('.item-id');

        if (!itemId.value) {

            e.preventDefault();

            alert('من فضلك اختر صنف من قائمة الأصناف');

            row.querySelector('.item-name').focus();

            return;
        }

    }

});


invoiceTypeSelect.addEventListener('change', function () {

    document.getElementById('invoiceTypeHidden').value = this.value;

    let addButton = document.getElementById('addInvoiceRowBtn');

    if (this.value === 'sale' || this.value === 'buy') {

        addButton.disabled = false;

    } else {

        addButton.disabled = true;

        lineItemsTbody.innerHTML = '';

        updateInvoiceSummary();

    }

});

function loadLastPrices(row) {

    let customerId = selectedCustomerId.value;
    let itemId = row.querySelector('.item-id').value;

    if (!customerId || !itemId) return;

    let url = `{{ route('invoices.last-prices') }}?customer_id=${customerId}&item_id=${itemId}`;

    console.log('Request URL:', url);

    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(async response => {

        let data = await response.json();

        console.log('Response Status:', response.status);
        console.log('Response Data:', data);

        if (!response.ok) {
            throw new Error(JSON.stringify(data));
        }

        return data;
    })
    .then(data => {

        document.getElementById('boxLastSalePrice').textContent =
            Number(data.last_sale_price).toLocaleString('en-US') + ' د.ع';

        document.getElementById('boxLastBuyPrice').textContent =
            Number(data.last_buy_price).toLocaleString('en-US') + ' د.ع';

    })
    .catch(error => {
        console.error('Last Prices Error:', error);
    });
}

let activeViewingInvoiceId = null;

function formatMoney(value) {
    return (Number(value) || 0).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }) + ' د.ع';
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    }[char]));
}

function formatInvoiceDate(date) {
    if (!date) return '-';

    return new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Africa/Cairo',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    }).format(new Date(date));
}

function viewInvoiceDetails(id) {

    activeViewingInvoiceId = id;

    fetch(`{{ url('/invoices') }}/${id}`, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })

    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status);
        }

        return response.json();
    })

    .then(result => {

        let invoice = result.data;

        console.log(invoice.d_invoice);

        // Invoice Information
        document.getElementById('viewInvIdText').textContent =
            `INV-#${invoice.id}`;

        document.getElementById('viewInvInternalId').textContent =
            `ID #${invoice.id}`;

        document.getElementById('viewInvDateText').textContent =
            formatInvoiceDate(invoice.created_at);

        document.getElementById('viewInvUserText').textContent =
            invoice.user?.name ?? '-';

        // Invoice Type
        document.getElementById('viewInvTypeBadge').innerHTML =
            invoice.type === 'sale'
                ? '<span class="badge badge-sale px-3 py-2 fs-6">فاتورة بيع</span>'
                : '<span class="badge badge-buy px-3 py-2 fs-6">فاتورة شراء</span>';

        // Customer Information
        document.getElementById('viewCustomerNameText').textContent =
            invoice.customer?.name ?? '-';

        document.getElementById('viewCustomerAddressText').textContent =
            invoice.customer?.address ?? '-';

        document.getElementById('viewCustomerPhoneText').textContent =
            'هاتف: ' + (invoice.customer?.phone ?? '-');

        // Portal Link
        let portalBox = document.getElementById('viewPortalLinkBox');
        let portalAnchor = document.getElementById('viewPortalLinkAnchor');

        if (invoice.portal_link) {

            portalBox.style.display = 'block';
            portalAnchor.href = invoice.portal_link;
            portalAnchor.textContent = invoice.portal_link;

        } else {

            portalBox.style.display = 'none';

        }

        // Invoice Items
        let tbody = document.getElementById('viewInvoiceItemsTbody');

        let html = '';

        invoice.d_invoice.forEach((detail, index) => {

            let price = Number(detail.price) || 0;
            let qty = Number(detail.qty) || 0;
            let discount = Number(detail.discount) || 0;

            // الخصم عندك نسبة مئوية
            let subtotal = price * qty;
            let discountAmount = subtotal * (discount / 100);
            let total = subtotal - discountAmount;

            html += `
                <tr>
                    <td class="text-center">${index + 1}</td>

                    <td class="fw-semibold">
                        ${escapeHTML(detail.items?.title ?? '-')}
                    </td>

                    <td class="text-start">
                        ${formatMoney(price)}
                    </td>

                    <td class="text-center">
                        ${qty}
                    </td>

                    <td class="text-start text-danger">
                        ${formatMoney(discountAmount)}
                    </td>

                    <td class="text-start fw-bold">
                        ${formatMoney(total)}
                    </td>
                </tr>
            `;

        });

        if (invoice.d_invoice.length === 0) {
            html = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        لا توجد أصناف في الفاتورة
                    </td>
                </tr>
            `;
        }

        tbody.innerHTML = html;

        // Invoice Total
        document.getElementById('viewInvTotalText').textContent =
            formatMoney(invoice.total);

        // Show Modal
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('viewInvoiceModal')
        ).show();

    })

    .catch(error => {
        console.error('View Invoice Error:', error);
        alert('حدث خطأ أثناء تحميل بيانات الفاتورة');
    });

    document.getElementById('delete_id').value = id;
}

function setInvoiceFormMode(mode, id = null) {

    const form = document.getElementById('createInvoiceForm');

    const methodInput = form.querySelector('input[name="_method"]');

    if (methodInput) {
        methodInput.remove();
    }

    if (mode === 'create') {

        form.action = form.dataset.storeUrl;

    } else {

        form.action = form.dataset.updateUrl.replace(':id', id);

        let input = document.createElement('input');

        input.type = 'hidden';
        input.name = '_method';
        input.value = 'PUT';

        form.appendChild(input);
    }
}



const urlParams = new URLSearchParams(window.location.search);

const invoiceId = urlParams.get('show');

if (invoiceId && /^\d+$/.test(invoiceId)) {

    viewInvoiceDetails(Number(invoiceId));

}

const viewInvoiceModal = document.getElementById('viewInvoiceModal');

viewInvoiceModal.addEventListener('hidden.bs.modal', function () {
    const url = new URL(window.location.href);

    if (url.searchParams.has('show')) {
        url.searchParams.delete('show');

        window.history.replaceState({}, '', url.pathname + url.search + url.hash);
    }
});

if (document.getElementById('successAlert')) {
    deleteInvoiceDraft();
}


function copyInvoiceLink(id) {

    let url = `{{ url('/invoice/show') }}/${id}`;

    navigator.clipboard.writeText(url)
        .then(() => {
            alert('✅ تم نسخ رابط الفاتورة بنجاح');
        })
        .catch(() => {
            alert('❌ فشل نسخ الرابط');
        });

}

async function shareInvoicePDF(id) {

    try {

        const response = await fetch(`/invoice/pdf/${id}`);

        if (!response.ok) {
            throw new Error('PDF Error');
        }

        const blob = await response.blob();

        const file = new File(
            [blob],
            `invoice-${id}.pdf`,
            { type: 'application/pdf' }
        );

        if (navigator.canShare && navigator.canShare({ files: [file] })) {

            await navigator.share({
                files: [file],
                title: `فاتورة رقم ${id}`,
                text: 'فاتورة من MED LINK'
            });

        } else {

            alert('المتصفح لا يدعم مشاركة الملفات مباشرة. سيتم تحميل الفاتورة.');

            const url = URL.createObjectURL(blob);

            const a = document.createElement('a');
            a.href = url;
            a.download = `invoice-${id}.pdf`;
            a.click();

            URL.revokeObjectURL(url);
        }

    } catch (error) {

        if (error.name !== 'AbortError') {
            alert('حدث خطأ أثناء مشاركة الفاتورة');
            console.error(error);
        }

    }

}
</script>




@endsection