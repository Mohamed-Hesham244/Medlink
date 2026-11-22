@extends('layouts.main')

@section('order')
     <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
                    <i class="bi bi-person-plus-fill"></i>
                    <span>إضافة عميل </span>
                </button>
@endsection

@section('css')
<style>
    @media print {

    body * {
        visibility: hidden !important;
    }

    #customerPaymentsPrintContainer,
    #customerPaymentsPrintContainer * {
        visibility: visible !important;
    }

    #customerPaymentsPrintContainer {
        display: block !important;
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        background: white;
        padding: 20px;
    }

    #customerTreatmentsPrintContainer,
    #customerTreatmentsPrintContainer * {
        visibility: visible !important;
    }

    #customerTreatmentsPrintContainer {
        display: block !important;
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        background: white;
        padding: 20px;
    }

    .modal,
    .sidebar,
    .navbar,
    button {
        display: none !important;
    }

    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    th, td {
        border: 1px solid #000 !important;
        padding: 8px !important;
    }

    @page {
        size: A4;
        margin: 15mm;
    }
}
</style>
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
            <!-- Search & Filter Toolbar -->
            <div class="card p-3 mb-4 shadow-sm">
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-start-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="customerSearchInput" class="form-control border-end-0" placeholder="ابحث بالاسم...">
                        </div>
                    </div>
                    <div class="col-md-6 text-md-start text-muted small" id="customerCountDisplay">
                        سجل العملاء والمستشفيات
                    </div>
                </div>
            </div>

            <!-- Customers Table -->
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>رقم العميل</th>
                                <th>اسم العميل </th>
                                <th>رقم الهاتف</th>
                                <th>العنوان</th>
                                <th>إجمالي الفواتير</th>
                                <th>رصيد الحساب</th>
                                <th class="text-start">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="customersTableBody">
                        
                              @foreach($customers as $c)
                   
                            <tr>
                                <td class="fw-bold">#{{ $c->id }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $c->name }}</div>
                                </td>
                                <td class="small text-secondary">{{ $c->phone }}</td>
                                <td class="small text-truncate" style="max-width: 220px;" title="بغداد - الكرخ، شارع الكندي"> {{ $c->address }}  </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $c->invoices->count() }}</span>
                                </td>
                                <td>
                             @if ($c->money + $c->total > 0)
                             <span class="badge bg-success-subtle text-success fw-bold">{{ $c->money + $c->total }} ج.م (مستحق علي العميل)</span>

                             @elseif (($c->money + $c->total) == 0)
                             <span class="badge bg-secondary-subtle text-secondary">{{ $c->money + $c->total }} ج.م (مسدد)</span>        
                             @else
                             <span class="badge bg-danger-subtle text-danger fw-bold">{{ $c->money + $c->total }} ج.م (مستحق للعميل)</span>                             
                             @endif
                             
                                </td>
                                <td class="text-start">
                                    <button class="btn btn-sm btn-outline-primary ms-1" onclick="openLedgerModal({{ $c->id }})" title="كشف الحساب">
                                        <i class="bi bi-journal-text ms-1"></i>كشف الحساب
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary" onclick="openEditCustomerModal({{ $c->id }}, {{ Js::from($c->name) ?? '' }}, {{ Js::from($c->phone) ?? '' }},{{ Js::from($c->address) }})" title="تعديل">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                           
                         @endforeach 
                        </tbody>
                    </table>
                </div>
                <div id="customersPagination" class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 p-3 border-top bg-light-subtle">
                     {{ $customers->links() }} 
             
                </div>
            </div>
        </main>


        <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addCustomerModalLabel">
                    <i class="bi bi-person-plus text-primary ms-2"></i>إضافة عميل جديد
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="addCustomerForm"  method="post" action="{{ Route('customers.add') }}">
                    <div class="mb-3">
                        @csrf
                        <label class="form-label fw-semibold">اسم العميل <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" required id="addCustName" name="name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">رقم الهاتف</label>
                        <input type="text" class="form-control" id="addCustPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">العنوان </label>
                        <textarea class="form-control" id="addCustAddress" rows="2" name="address"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" id="saveAddCustomerBtn">حفظ العميل</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-labelledby="editCustomerModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editCustomerModalLabel">تعديل بيانات العميل</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <form id="editCustomerForm" method="post" action="{{ Route('customer.update') }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="customer_id" id="editCustId" value="-1">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">اسم العميل <span class="text-danger">*</span></label>
                        <input type="text" name="name"  class="form-control" id="editCustName" required="">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">رقم الهاتف</label>
                        <input type="text"  name="phone" class="form-control" id="editCustPhone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">العنوان</label>
                        <textarea class="form-control" name="address" id="editCustAddress" rows="2"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-primary" id="saveEditCustomerBtn">حفظ التغييرات</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="customerLedgerModal" tabindex="-1" aria-labelledby="customerLedgerModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="customerLedgerModalLabel">
                    <i class="bi bi-file-text text-primary ms-2"></i>كشف الحساب والتعاملات المالية
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Customer Header -->
                <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1" id="ledgerCustomerName">مستشفى الأمل التخصصي</h4>
                        <div class="text-secondary small" id="ledgerCustomerPhone">هاتف: 07701234567</div>
                        <div class="text-secondary small" id="ledgerCustomerAddress">العنوان: بغداد - الكرخ، شارع الكندي</div>
                    </div>
                    <div class="text-start">
                        <span class="small text-muted d-block">الرصيد الصافي المتبقي</span>
                        <h4 class="fw-bold mb-0 text-danger" id="ledgerNetBalance">2,500,000 ج.م (مستحق بذمة العميل)</h4>
                    </div>
                </div>

                <!-- Financial Metric Blocks -->
                <div class="row g-2 mb-4 text-center">
                    <div class="col-3">
                        <div class="p-2 border rounded bg-light">
                            <span class="small text-muted d-block">إجمالي المبيعات</span>
                            <strong class="text-success small" id="ledgerTotalSales">5,000,000 ج.م</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 border rounded bg-light">
                            <span class="small text-muted d-block">استلام النقديه</span>
                            <strong class="text-teal small" style="color: var(--primary-color);" id="ledgerTotalReceived">2,500,000 ج.م</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 border rounded bg-light">
                            <span class="small text-muted d-block">المشتريات / التوريد</span>
                            <strong class="text-primary small" id="ledgerTotalPurchases">0 ج.م</strong>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="p-2 border rounded bg-light">
                            <span class="small text-muted d-block">دفع النقديه</span>
                            <strong class="text-warning small" id="ledgerTotalPaid">0 ج.م</strong>
                        </div>
                    </div>
                </div>

                <!-- Tabs for Invoices vs Payments -->
                <ul class="nav nav-pills mb-3" id="ledgerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm active" id="tab-invoices" data-bs-toggle="pill" data-bs-target="#content-invoices" type="button" role="tab" aria-selected="true">
                            <i class="bi bi-receipt ms-1"></i>فواتير التعامل (<span id="ledgerInvCount">2</span>)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link btn-sm" id="tab-payments" data-bs-toggle="pill" data-bs-target="#content-payments" type="button" role="tab" aria-selected="false" tabindex="-1">
                            <i class="bi bi-cash-stack ms-1"></i>سجل السندات والمدفوعات (<span id="ledgerPayCount">1</span>)
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="ledgerTabContent">
                    <!-- Invoices Pane with SEARCH BAR -->
                    <div class="tab-pane fade active show" id="content-invoices" role="tabpanel" aria-labelledby="tab-invoices">

                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>رقم الفاتورة</th>
                                        <th>التاريخ</th>
                                        <th>النوع</th>
                                        <th>المجموع</th>
                                        <th class="text-start">الإجراء</th>
                                    </tr>
                                </thead>
                                <tbody id="ledgerInvoicesTbody">
            <tr>
                <td class="fw-bold">#1024</td>
                <td class="small text-secondary">2026-10-26</td>
                <td>
                    <span class="badge badge-sale">
                        فاتورة بيع
                    </span>
                </td>
                <td class="fw-semibold">1,250,000 ج.م</td>
                <td class="text-start">
                    <a href="invoices.html?view=1024" class="btn btn-sm btn-outline-primary py-0 px-2">
                        <i class="bi bi-eye"></i> عرض
                    </a>
                </td>
            </tr>
        
            <tr>
                <td class="fw-bold">#1021</td>
                <td class="small text-secondary">2026-10-24</td>
                <td>
                    <span class="badge badge-sale">
                        فاتورة بيع
                    </span>
                </td>
                <td class="fw-semibold">3,750,000 ج.م</td>
                <td class="text-start">
                    <a href="invoices.html?view=1021" class="btn btn-sm btn-outline-primary py-0 px-2">
                        <i class="bi bi-eye"></i> عرض
                    </a>
                </td>
            </tr>
        </tbody>
                            </table>
                        </div>
                        <!-- Ledger Invoices Pagination -->
                        <div id="ledgerInvoicesPagination"></div>
                    </div>

                    <!-- Payments Pane -->
                    <div class="tab-pane fade" id="content-payments" role="tabpanel" aria-labelledby="tab-payments">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted fw-semibold">الحركات النقدية والمصرفية المسجلة</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="printCustomerPaymentsHistory()">
                                <i class="bi bi-printer ms-1"></i>طباعة سجل السندات والمدفوعات
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>رقم السند</th>
                                        <th>التاريخ</th>
                                        <th>النوع</th>
                                        <th>المبلغ</th>
                                    </tr>
                                </thead>
                                <tbody id="ledgerPaymentsTbody">
                <tr>
                    <td class="fw-bold">#301</td>
                    <td class="small text-secondary">2026-10-25</td>
                    <td>
                        <span class="badge badge-receive">
                            سند قبض
                        </span>
                    </td>
                    <td class="fw-semibold text-teal" style="color: var(--primary-color);">2,500,000 ج.م</td>
                </tr>
            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary ms-auto" onclick="printCustomerFullTreatments()">
                    <i class="bi bi-printer-fill ms-1"></i>طباعة كشف جميع التعاملات (فواتير وسندات)
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>


<div id="customerPaymentsPrintContainer" style="display: none;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-primary">MED LINK</h3>
            <div class="text-muted small">نظام إدارة التوزيع الطبي والصيدلي والمعاملات المالية</div>
            <div class="text-secondary small mt-1">مجمع مدينة الطب • هاتف: +964 770 000 1122</div>
        </div>
        <div class="text-start">
            <h4 class="fw-bold text-secondary mb-1">كشف السندات والمدفوعات</h4>
            <div class="small text-muted">تاريخ الطباعة: <span class="print-current-date"></span></div>
        </div>
    </div>

    <div class="p-3 bg-light rounded-3 mb-4 border">
        <h5 class="fw-bold mb-1" id="printPayCustName">-</h5>
        <div class="small text-secondary" id="printPayCustPhone">-</div>
        <div class="small text-secondary" id="printPayCustAddress">-</div>
    </div>

    <div class="row g-2 mb-4 text-center">
        <div class="col-6">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">إجمالي المبالغ المستلمة (وارد نقدي)</span>
                <strong class="fs-5 text-success" id="printPayTotalReceived">0 ج.م</strong>
            </div>
        </div>
        <div class="col-6">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">إجمالي المبالغ المصروفة (صادر نقدي)</span>
                <strong class="fs-5 text-warning" id="printPayTotalPaid">0 ج.م</strong>
            </div>
        </div>
    </div>

    <h6 class="fw-bold border-bottom pb-2 mb-3">سجل السندات المالية التفصيلي</h6>
    <table class="table table-bordered table-sm align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th style="width: 15%;">رقم السند</th>
                <th style="width: 35%;">التاريخ والوقت</th>
                <th style="width: 25%;">نوع الحركة</th>
                <th style="width: 25%;" class="text-start">المبلغ (ج.م)</th>
            </tr>
        </thead>
        <tbody id="printPayTableBody"></tbody>
    </table>

    <div class="d-flex justify-content-between pt-4 border-top text-muted small mt-5">
        <div>صادر من نظام MED Link المالي</div>
        <div>المسؤول المالي المعتمد: _______________________</div>
    </div>
</div>

<div id="customerTreatmentsPrintContainer" style="display: none;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h3 class="fw-bold mb-0 text-primary">MED LINK</h3>
            <div class="text-muted small">نظام إدارة التوزيع الطبي والصيدلي والمعاملات المالية</div>
            <div class="text-secondary small mt-1">مجمع مدينة الطب • هاتف: +964 770 000 1122</div>
        </div>
        <div class="text-start">
            <h4 class="fw-bold text-secondary mb-1">كشف حساب تفصيلي</h4>
            <div class="badge bg-secondary mb-1">جميع التعاملات والحركات المالية</div>
            <div class="small text-muted">تاريخ الطباعة: <span class="print-current-date"></span></div>
        </div>
    </div>

    <div class="p-3 bg-light rounded-3 mb-4 border">
        <h5 class="fw-bold mb-1" id="printTreatCustName">-</h5>
        <div class="small text-secondary" id="printTreatCustPhone">-</div>
        <div class="small text-secondary" id="printTreatCustAddress">-</div>
    </div>

    <!-- Summary Box -->
    <div class="row g-2 mb-4 text-center">
        <div class="col-3">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">إجمالي المبيعات المفوترة</span>
                <strong class="text-success" id="printTreatTotalSales">0 ج.م</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">المقبوضات المستلمة</span>
                <strong class="text-teal" id="printTreatTotalReceived">0 ج.م</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">المشتريات والتوريد</span>
                <strong class="text-primary" id="printTreatTotalPurchases">0 ج.م</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <span class="small text-muted d-block">المدفوعات الصادرة</span>
                <strong class="text-warning" id="printTreatTotalPaid">0 ج.م</strong>
            </div>
        </div>
    </div>

    <div class="p-3 rounded mb-4 text-center border" style="background-color: #f8fafc;">
        <span class="text-uppercase small fw-bold text-secondary d-block">الرصيد الحالي الصافي</span>
        <h3 class="fw-bold mb-0" id="printTreatNetBalance">0 ج.م</h3>
    </div>

    <!-- Section 1: Invoices -->
    <h6 class="fw-bold border-bottom pb-2 mb-2 text-primary">1. الفواتير المسجلة (بيع وشراء)</h6>
    <table class="table table-bordered table-sm align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th style="width: 15%;">رقم الفاتورة</th>
                <th style="width: 35%;">التاريخ</th>
                <th style="width: 25%;">نوع الفاتورة</th>
                <th style="width: 25%;" class="text-start">المبلغ الإجمالي</th>
            </tr>
        </thead>
        <tbody id="printTreatInvoicesTableBody"></tbody>
    </table>

    <!-- Section 2: Payments -->
    <h6 class="fw-bold border-bottom pb-2 mb-2 text-primary">2. السندات المالية المسجلة (حركة الصندوق)</h6>
    <table class="table table-bordered table-sm align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th style="width: 15%;">رقم السند</th>
                <th style="width: 35%;">التاريخ</th>
                <th style="width: 25%;">نوع الحركة</th>
                <th style="width: 25%;" class="text-start">المبلغ</th>
            </tr>
        </thead>
        <tbody id="printTreatPaymentsTableBody"></tbody>
    </table>

    <div class="d-flex justify-content-between pt-4 border-top text-muted small mt-5">
        <div>كشف حساب رسمي معتمد • MED Link</div>
        <div>توقيع وموافقة العميل: _______________________</div>
        <div>المحاسب المالي المعتمد: _______________________</div>
    </div>
</div>
@endsection


@section('js')
<script>
function printCustomerPaymentsHistory() {

    let customerName = document.getElementById('ledgerCustomerName').textContent;
    let customerPhone = document.getElementById('ledgerCustomerPhone').textContent;
    let customerAddress = document.getElementById('ledgerCustomerAddress').textContent;

    let totalReceived = document.getElementById('ledgerTotalReceived').textContent;
    let totalPaid = document.getElementById('ledgerTotalPaid').textContent;

    let payments = document.querySelectorAll('#ledgerPaymentsTbody tr');

    let rows = '';

    payments.forEach(row => {
        rows += row.outerHTML;
    });

    let printWindow = window.open('', '_blank');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>كشف السندات والمدفوعات</title>

            <style>
                body {
                    font-family: Arial, sans-serif;
                    direction: rtl;
                    padding: 20px;
                }

                h2, h3 {
                    text-align: center;
                }

                .header {
                    border-bottom: 2px solid #000;
                    padding-bottom: 15px;
                    margin-bottom: 20px;
                }

                .customer-info {
                    background: #f5f5f5;
                    padding: 15px;
                    margin-bottom: 20px;
                }

                .summary {
                    display: flex;
                    gap: 15px;
                    margin-bottom: 20px;
                }

                .box {
                    flex: 1;
                    border: 1px solid #000;
                    padding: 10px;
                    text-align: center;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th, td {
                    border: 1px solid #000;
                    padding: 8px;
                    text-align: center;
                }

                th {
                    background: #eee;
                }

                @media print {
                    body {
                        padding: 0;
                    }
                }
            </style>
        </head>

        <body>

            <div class="header">
                <h2>MED LINK</h2>
                <h3>كشف السندات والمدفوعات</h3>
                <p>تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')}</p>
            </div>

            <div class="customer-info">
                <h3>${customerName}</h3>
                <p>${customerPhone}</p>
                <p>${customerAddress}</p>
            </div>

            <div class="summary">

                <div class="box">
                    <strong>إجمالي المقبوضات</strong>
                    <p>${totalReceived}</p>
                </div>

                <div class="box">
                    <strong>إجمالي المدفوعات</strong>
                    <p>${totalPaid}</p>
                </div>

            </div>

            <h3>سجل السندات المالية</h3>

            <table>
                <thead>
                    <tr>
                        <th>رقم السند</th>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>المبلغ</th>
                    </tr>
                </thead>

                <tbody>
                    ${rows}
                </tbody>
            </table>

        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
    };
}

function printCustomerFullTreatments() {

    let customerName = document.getElementById('ledgerCustomerName').textContent;
    let customerPhone = document.getElementById('ledgerCustomerPhone').textContent;
    let customerAddress = document.getElementById('ledgerCustomerAddress').textContent;

    let totalSales = document.getElementById('ledgerTotalSales').textContent;
    let totalReceived = document.getElementById('ledgerTotalReceived').textContent;
    let totalPurchases = document.getElementById('ledgerTotalPurchases').textContent;
    let totalPaid = document.getElementById('ledgerTotalPaid').textContent;
    let balance = document.getElementById('ledgerNetBalance').textContent;

    let invoices = document.querySelectorAll('#ledgerInvoicesTbody tr');
    let payments = document.querySelectorAll('#ledgerPaymentsTbody tr');

    let invoiceRows = '';
    let paymentRows = '';

    invoices.forEach(row => {
        invoiceRows += row.outerHTML;
    });

    payments.forEach(row => {
        paymentRows += row.outerHTML;
    });

    let printWindow = window.open('', '_blank');

    printWindow.document.write(`
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>كشف حساب العميل</title>

            <style>
                body {
                    font-family: Arial, sans-serif;
                    direction: rtl;
                    padding: 20px;
                }

                h2, h3, h4 {
                    text-align: center;
                }

                .header {
                    border-bottom: 2px solid #000;
                    padding-bottom: 15px;
                    margin-bottom: 20px;
                }

                .customer-info {
                    background: #f5f5f5;
                    padding: 15px;
                    margin-bottom: 20px;
                }

                .summary {
                    display: grid;
                    grid-template-columns: repeat(4, 1fr);
                    gap: 10px;
                    margin-bottom: 20px;
                }

                .box {
                    border: 1px solid #000;
                    padding: 10px;
                    text-align: center;
                }

                .balance {
                    border: 2px solid #000;
                    padding: 15px;
                    text-align: center;
                    margin-bottom: 20px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 25px;
                }

                th, td {
                    border: 1px solid #000;
                    padding: 8px;
                    text-align: center;
                }

                th {
                    background: #eee;
                }

                @media print {
                    body {
                        padding: 0;
                    }

                    thead {
                        display: table-header-group;
                    }

                    tr {
                        page-break-inside: avoid;
                    }
                }
            </style>
        </head>

        <body>

            <div class="header">
                <h2>MED LINK</h2>
                <h3>كشف حساب تفصيلي</h3>
                <p>تاريخ الطباعة: ${new Date().toLocaleDateString('ar-EG')}</p>
            </div>

            <div class="customer-info">
                <h3>${customerName}</h3>
                <p>${customerPhone}</p>
                <p>${customerAddress}</p>
            </div>

            <div class="summary">

                <div class="box">
                    <strong>إجمالي المبيعات</strong>
                    <p>${totalSales}</p>
                </div>

                <div class="box">
                    <strong>المقبوضات</strong>
                    <p>${totalReceived}</p>
                </div>

                <div class="box">
                    <strong>المشتريات</strong>
                    <p>${totalPurchases}</p>
                </div>

                <div class="box">
                    <strong>المدفوعات</strong>
                    <p>${totalPaid}</p>
                </div>

            </div>

            <div class="balance">
                <h3>الرصيد الحالي</h3>
                <h2>${balance}</h2>
            </div>

            <h3>الفواتير</h3>

            <table>
                <thead>
                    <tr>
                        <th>رقم الفاتورة</th>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>المبلغ</th>
                    </tr>
                </thead>

                <tbody>
                    ${invoiceRows}
                </tbody>
            </table>

            <h3>السندات والمدفوعات</h3>

            <table>
                <thead>
                    <tr>
                        <th>رقم السند</th>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>المبلغ</th>
                    </tr>
                </thead>

                <tbody>
                    ${paymentRows}
                </tbody>
            </table>

        </body>
        </html>
    `);

    printWindow.document.close();

    printWindow.onload = function () {
        printWindow.focus();
        printWindow.print();
    };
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

let searchInput = document.getElementById('customerSearchInput');
let tableBody = document.getElementById('customersTableBody');
let pagination = document.getElementById('customersPagination');

let searchTimer;
let controller;

function escapeHtml(value) {
    if (value === null || value === undefined) return '';

    return String(value).replace(/[&<>"']/g, function (char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}

async function loadCustomers(url) {

    if (controller) {
        controller.abort();
    }

    controller = new AbortController();

    try {

        let response = await fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            signal: controller.signal
        });

        if (!response.ok) {
            throw new Error('Request failed');
        }

        let result = await response.json();

        tableBody.innerHTML = '';

        if (result.customers.length === 0) {

            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted p-4">
                        لا توجد نتائج
                    </td>
                </tr>
            `;

        } else {

            result.customers.forEach(customer => {

                tableBody.innerHTML += `
                    <tr>
                        <td class="fw-bold">#${customer.id}</td>

                        <td>
                            <div class="fw-semibold">
                                ${escapeHtml(customer.name)}
                            </div>
                        </td>

                        <td class="small text-secondary">
                            ${escapeHtml(customer.phone)}
                        </td>

                        <td class="small text-truncate" style="max-width:220px">
                            ${escapeHtml(customer.address)}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                          ${(customer.invoices.length)}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-danger-subtle text-danger fw-bold">
                                +2,500,000 ج.م (مستحق)
                            </span>
                        </td>

                        <td class="text-start">

                            <button class="btn btn-sm btn-outline-primary ms-1"
                                onclick="openLedgerModal(${customer.id})">
                                <i class="bi bi-journal-text ms-1"></i>
                                كشف الحساب
                            </button>

                       <button class="btn btn-sm btn-outline-secondary"
    onclick='openEditCustomerModal(
        ${customer.id},
        ${JSON.stringify(customer.name)},
        ${JSON.stringify(customer.phone ?? '')},
        ${JSON.stringify(customer.address ?? '')}
    )'>

    <i class="bi bi-pencil"></i>
</button>

                        </td>
                    </tr>
                `;

            });

        }

        pagination.innerHTML = result.links;

    } catch (error) {

        if (error.name !== 'AbortError') {
            console.error(error);
        }

    }

}


// Search
searchInput.addEventListener('input', function () {

    clearTimeout(searchTimer);

    searchTimer = setTimeout(function () {

        let url = "{{ route('customers.all') }}";

        let params = new URLSearchParams();

        params.set('search', searchInput.value);

        loadCustomers(url + '?' + params.toString());

    }, 500);

});


// Pagination
pagination.addEventListener('click', function (e) {

    let link = e.target.closest('a');

    if (!link) return;

    e.preventDefault();

    loadCustomers(link.href);

});

</script>

<script>
function openEditCustomerModal(id, name = '', phone = '', address = '') {
    document.getElementById('editCustId').value = id;
    document.getElementById('editCustName').value = name;
    document.getElementById('editCustPhone').value = phone;
    document.getElementById('editCustAddress').value = address;

    const modal = new bootstrap.Modal(document.getElementById('editCustomerModal'));
    modal.show();
}    
</script>

<script>
async function openLedgerModal(id) {

    const modalElement = document.getElementById('customerLedgerModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

    modal.show();

    const invoicesBody = document.getElementById('ledgerInvoicesTbody');
    const paymentsBody = document.getElementById('ledgerPaymentsTbody');

    invoicesBody.innerHTML = `
        <tr>
            <td colspan="5" class="text-center p-4">
                جاري تحميل الفواتير...
            </td>
        </tr>
    `;

    paymentsBody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center p-4">
                جاري تحميل المدفوعات...
            </td>
        </tr>
    `;

    try {

        let response = await fetch(`/customer/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        if (!response.ok) {
            throw new Error('حدث خطأ أثناء جلب بيانات العميل');
        }

        let result = await response.json();

        let customer = result.data;

        // بيانات العميل

        document.getElementById('ledgerCustomerName').textContent = customer.name;

        document.getElementById('ledgerCustomerPhone').textContent =
            'هاتف: ' + (customer.phone ?? 'غير متوفر');

        document.getElementById('ledgerCustomerAddress').textContent =
            'العنوان: ' + (customer.address ?? 'غير متوفر');


        // الفواتير

        let invoices = customer.invoices ?? [];

        document.getElementById('ledgerInvCount').textContent = invoices.length;

        let totalSales = 0;
        let totalPurchases = 0;

        invoicesBody.innerHTML = '';

        if (invoices.length === 0) {

            invoicesBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted p-4">
                        لا توجد فواتير لهذا العميل
                    </td>
                </tr>
            `;

        } else {

            invoices.forEach(invoice => {

                if (invoice.type === 'sale') {
                    totalSales += Number(invoice.total);
                } else {
                    totalPurchases += Number(invoice.total);
                }

                invoicesBody.innerHTML += `
                    <tr>
                        <td class="fw-bold">#${invoice.id}</td>

                        <td class="small text-secondary">
                            ${invoice.created_at ? new Date(invoice.created_at).toLocaleDateString('en-GB') : '-'}
                        </td>

                        <td>
                            <span class="badge ${invoice.type === 'sale' ? 'badge-sale' : 'badge-buy'}">
                                ${invoice.type === 'sale' ? 'فاتورة بيع' : 'فاتورة شراء'}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            ${Number(invoice.total).toLocaleString('en-US')}
                        </td>
                        <td class="text-start">
                            <a href="/invoices?show=${invoice.id}"
                               class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> عرض
                            </a>
                        </td>
                    </tr>
                `;

            });

        }



// المدفوعات

let payments = customer.payments ?? [];

document.getElementById('ledgerPayCount').textContent = payments.length;

let totalReceived = 0;
let totalPaid = 0;

paymentsBody.innerHTML = '';

if (payments.length === 0) {

    paymentsBody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center text-muted p-4">
                لا توجد مدفوعات لهذا العميل
            </td>
        </tr>
    `;

} else {

    payments.forEach(payment => {

        let money = Number(payment.money) || 0;

        if (payment.type === 'Recieve') {
            totalReceived += money;
        }

        if (payment.type === 'pay') {
            totalPaid += money;
        }

        let isReceive = payment.type === 'Recieve';

        paymentsBody.innerHTML += `
            <tr>
                <td class="fw-bold">#${payment.id}</td>

                <td class="small text-secondary">
                    ${payment.created_at
                        ? new Date(payment.created_at).toLocaleDateString('en-GB')
                        : '-'}
                </td>

                <td>
                    <span class="badge ${isReceive ? 'badge-receive' : 'badge-pay'}">
                        ${isReceive ? 'استلام نقديه' : 'دفع نقديه'}
                    </span>
                </td>

                <td class="fw-semibold">
                    ${money.toLocaleString('en-US')} ج.م
                </td>
            </tr>
        `;
    });

}


// الإجماليات

let balance = totalSales + totalReceived + totalPurchases + totalPaid;

console.log(balance);

document.getElementById('ledgerTotalSales').textContent =
    totalSales.toLocaleString('en-US') + ' ج.م';

document.getElementById('ledgerTotalReceived').textContent =
    totalReceived.toLocaleString('en-US') + ' ج.م';

document.getElementById('ledgerTotalPurchases').textContent =
    totalPurchases.toLocaleString('en-US') + ' ج.م';

document.getElementById('ledgerTotalPaid').textContent =
    totalPaid.toLocaleString('en-US') + ' ج.م';

document.getElementById('ledgerNetBalance').textContent =
    Math.abs(balance).toLocaleString('en-US') +
    (balance >= 0
        ? ' (مستحق علي العميل)'
        : ' (مستحق للعميل)');

    } catch (error) {

        console.error(error);

        invoicesBody.innerHTML = `
            <tr>
                <td colspan="5" class="text-center text-danger p-4">
                    حدث خطأ أثناء تحميل البيانات
                </td>
            </tr>
        `;

    }

}
</script>
@endsection