<?php

namespace App\Http\Controllers;

use App\Models\d_invoice;
use App\Models\invoice;
use App\Models\item;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Mpdf\Mpdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Throwable;

use function Laravel\Prompts\error;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{


if ($request->hasAny(['search', 'type'])) {

    $search = $request->search;
    $type = $request->type;

$invoices = invoice::query();

if (filled($search)) {
    $invoices->whereHas('customer', function ($customer) use ($search) {
        $customer->where('name', 'LIKE', "%{$search}%");
    });
}
    if ($type && $type != 'all') {
        $invoices->where('type', '=', $type);
    }

    $invoices = $invoices->with([
        'customer:id,name',
        'user:id,name'
    ])
    ->orderBy('id', 'desc')
    ->simplepaginate(25)
    ->withQueryString();


    return response()->json([
        'invoices' => $invoices->items(),
        'links' => $invoices->links()->render()
    ]);
}

$invoices = invoice::with([
    'customer:id,name',
    'user:id,name'
])
->orderBy('id', 'desc')
->simplepaginate(25)
->withQueryString();


return view('invoice.index', compact('invoices'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {



        $request->validate([
            'customer'=>'required|integer|exists:customers,id',
            'type'=>'required| in:sale,buy',
            'items'=>'required|array|min:1',
            'items.*.item_id'=>'required|integer|distinct|exists:items,id',
            'items.*.price'=>'required|numeric|min:1',
            'items.*.qty'=>'required|integer|min:1',
            'items.*.discount'=>'required|numeric|between:0,100'
        ]);


        try{
            DB::transaction(function() use($request) {
                 $invoice = new invoice();

        $invoice->type=$request->type;
        $invoice->customer_id = $request->customer;
        $invoice->user_id = Auth::id();
        $invoice->total = 0;
        $invoice->portal_link = $request->portal_link;

        

        $invoice->save();


            
            $items = $request->items;
            $total = 0;
            foreach ($items as $item) {
                $d_invoice = new d_invoice();
                $d_invoice->item_id = $item['item_id'];
                $d_invoice->price = $item['price'];
                $d_invoice->discount = $item['discount'];
                $d_invoice->qty = $item['qty'];
                $d_invoice->invoice_id = $invoice['id'];

                $item_stock = item::where('id' , $item['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

                if($request->type == 'sale'){
                    if($item['qty'] > $item_stock->qty){
                            throw new Exception('الكمية المطلوبة غير متاحة للصنف: ' . $item_stock->title);
                    }

                           $item_stock->qty -= $item['qty'];


                }else{
                        $item_stock->qty+=$item['qty'];
                        
                        }
                        $item_stock->save();
                

                $total += ($item['qty']*$item['price']) - (($item['discount']/100) * ($item['qty']*$item['price']));    
         
                $d_invoice->save();
                }
        

                if($invoice->type == 'buy'){

                    $invoice->total = $total * -1;
                }else{
                    $invoice->total = $total;     
                }


        $invoice->save();

        
        
        });
        return back()->with('success' , 'تم تسجيل الفاتوره بنجاح');


        }catch(Exception $e){
        return back()->with('error' , $e->getMessage());

        }

       

    }

    /**
     * Display the specified resource.
     */
   public function show($id)
{
    $invoice = invoice::with([
        'd_invoice.items:id,title',
        'customer:id,name,address,phone',
        'user:id,name'
    ])->findOrFail($id);

    return response()->json([
        'data' => $invoice
    ]);
}


    public function show_invoice($id){

    $invoice = invoice::with([
        'd_invoice.items',
        'customer:id,name,address,phone'
    ])->findOrFail($id);


    return view('invoice.show' , compact('invoice'));


    }


public function pdf($id)
{
    $invoice = invoice::with([
        'd_invoice.items',
        'customer:id,name,address,phone'
    ])->findOrFail($id);

    $html = view('invoice.pdf', compact('invoice'))->render();

    $mpdf = new Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'orientation' => 'P',
        'default_font' => 'dejavusans',
        'autoScriptToLang' => true,
        'autoLangToFont' => true,
        'tempDir' => storage_path('app/mpdf')
    ]);

    $mpdf->SetDirectionality('rtl');

    $mpdf->WriteHTML($html);

    return response(
        $mpdf->Output('invoice-'. date('Y-m-d H:i')  . $id . '.pdf', 'S')
    )->header('Content-Type', 'application/pdf')
     ->header('Content-Disposition', 'inline; filename="invoice-' . $id . date('Y-m-d H:i') . '.pdf"');
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
    $data =  $request->validate([
    'id'=>'required|integer|exists:invoices,id',
    'type'=>'in:sale,buy',
    'items'=>'required|array|min:1',
    'items.*.item_id'=>'required|integer|distinct|exists:items,id',
    'items.*.price'=>'required|numeric|min:1',
    'items.*.qty'=>'required|integer|min:1',
    'items.*.discount'=>'required|numeric|between:0,100'
    ]);

        
    try{

        DB::transaction(function () use($data , $request){

        $invoice = invoice::where('id',$data['id'])->lockForUpdate()->firstOrFail();

        $details = $invoice->d_invoice()->lockForUpdate()->get();

foreach ($details as $d) {
    $item = $d->items()->lockForUpdate()->firstOrFail();
            if($invoice->type == 'sale'){

                $item->qty += $d->qty;
            }else{
        if ($item->qty < $d->qty) {
        throw new Exception('لا يمكن تعديل الفاتورة لعدم كفاية المخزون');
        }
    $item->qty -= $d->qty;
            }
            $item->save();
            }

$invoice->d_invoice()->delete();


            $items = $data['items'];
            $total = 0;
            foreach ($items as $item) {
                $d_invoice = new d_invoice();
                $d_invoice->item_id = $item['item_id'];
                $d_invoice->price = $item['price'];
                $d_invoice->discount = $item['discount'];
                $d_invoice->qty = $item['qty'];
                $d_invoice->invoice_id = $invoice['id'];

                $item_stock = item::where('id' , $item['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

                if($invoice->type == 'sale'){
                    if($item['qty'] > $item_stock->qty){
                            throw new Exception('الكمية المطلوبة غير متاحة للصنف: ' . $item_stock->title);
                    }

                           $item_stock->qty -= $item['qty'];


                }else{
                        $item_stock->qty+=$item['qty'];
                        
                        }
                        $item_stock->save();
                

                $total += ($item['qty']*$item['price']) - (($item['discount']/100) * ($item['qty']*$item['price']));    
         
                $d_invoice->save();
                }
        

                if($request->has('portal_link')){

                    $invoice->portal_link = $request->portal_link;
                }


                if($invoice->type == 'buy'){

                    $invoice->total = $total * -1;
                }else{
                    $invoice->total = $total;     
                }



        $invoice->save();






        });


        return back()->with('success','تم تعديل بيانات الفاتوره بنجاح');    
        
        }
        catch(Throwable $e){
        return back()->with('error',$e->getMessage());    
        }
            
            
        }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {

    $request->validate([
        'id'=>'required|min:0|exists:invoices,id'
    ]);

    $id = $request->id;

    try{    DB::transaction(function() use($id){

        $invoice = invoice::where('id',$id)->lockForUpdate()->firstOrFail();

        $d_invoice = $invoice->d_invoice()->lockForUpdate()->get();

        
        foreach($d_invoice as $d){
            $item = $d->items()->lockForUpdate()->firstOrFail();
            if($invoice->type == 'sale'){

                $item->qty += $d->qty;
            }else{
        if ($item->qty < $d->qty) {
        throw new Exception('لا يمكن حذف الفاتورة لعدم كفاية المخزون');
        }
    $item->qty -= $d->qty;
            }

        $item->save();

        }
        $invoice->delete();

        
        
        
        });
        return back()->with('success','تم حذف الفاتوره بنجاح');
    }catch(Throwable $e){


        return back()->with('error',$e->getMessage());
    }




        }



}
