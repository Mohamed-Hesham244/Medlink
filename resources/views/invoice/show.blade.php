  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <!-- Bootstrap 5 RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
 
    <title></title>

  </head>
  <body>
    
      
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
                        <h3 class="fw-bold text-secondary mb-1" id="viewInvIdText">INV-#{{ $invoice->id }}</h3>
                        @if ($invoice->type == 'sale')
                       <div id="viewInvTypeBadge" class="mb-2"><span class="badge badge-sale px-3 py-2 fs-6">فاتورة بيع</span></div>
                        @else
                        <div id="viewInvTypeBadge" class="mb-2"><span class="badge badge-buy px-3 py-2 fs-6">فاتورة شراء</span></div>
                        @endif
                       
                        <div class="small text-muted">التاريخ: <strong id="viewInvDateText">{{ $invoice->created_at }}</strong></div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="row mb-4">
                    <div class="col-7">
                        <span class="text-uppercase small fw-bold text-muted d-block">الجهة / العميل:</span>
                        <h5 class="fw-bold mb-1" id="viewCustomerNameText">{{ $invoice->customer->name }}</h5>
                        <div class="small text-secondary" id="viewCustomerAddressText">{{ $invoice->customer->address }}</div>
                        <div class="small text-secondary" id="viewCustomerPhoneText">هاتف: {{ $invoice->customer->phone }}</div>
                    </div>
                    <div class="col-5 text-start">
                        <span class="text-uppercase small fw-bold text-muted d-block">تفاصيل الفاتورة:</span>
                        <div id="viewPortalLinkBox" class="small mt-1">
                            رابط البوابة: <a href="{{ $invoice->portal_link }}" target="_blank" id="viewPortalLinkAnchor" class="fw-bold text-primary text-truncate d-inline-block" style="max-width: 200px;">Portal_link</a>
                        </div>
                    </div>
                </div>
                
                <!-- Products Table in Invoice -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 45%;">اسم الصنف </th>
                                <th class="text-start" style="width: 15%;">سعر المفرد</th>
                                <th class="text-center" style="width: 10%;">الكمية</th>
                                <th class="text-start" style="width: 10%;">الخصم</th>
                                <th class="text-start" style="width: 15%;">المجموع الفرعي</th>
                            </tr>
                        </thead>
                        <tbody id="viewInvoiceItemsTbody">
                            @foreach ($invoice->d_invoice as $item)
                                
                            
                            <tr>
                                <td class="text-center">{{ $item->id }}</td>
                                <td class="fw-semibold">{{ $item->items->title }}</td>
                                <td class="text-start">{{ $item->price }} ج.م</td>
                                <td class="text-center">{{ $item->qty }}</td>
                                <td class="text-start text-danger">{{ $item->discount }} </td>
                                <td class="text-start fw-bold">{{ ($item['qty']*$item['price']) - (($item['discount']/100) * ($item['qty']*$item['price'])); }} ج.م</td>
                            </tr>
                            
                            @endforeach

                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-start fs-6">المجموع الكلي الصافي:</th>
                                <th class="text-start fs-5 text-teal" style="color: var(--primary-color);" id="viewInvTotalText">{{ $invoice->total  * -1}} ج.م</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                
                <div class="d-flex justify-content-between text-muted small pt-3 border-top">
                    <div>الرقم المرجعي الإلكتروني: <span id="viewInvInternalId">ID #1024</span></div>
                </div>
            </div>


            

        </body>
        </html>