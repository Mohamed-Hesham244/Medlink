<?php

namespace App\Http\Controllers;

use App\Models\d_invoice;
use App\Models\invoice;
use App\Models\item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $criticalstock = item::where('qty','<',15)->count();
        
        $search = $request->search;

$items = item::whereAny(['title'], 'LIKE', "%{$search}%")
    ->orderBy('id', 'asc')
    ->paginate(25)
    ->withQueryString();

    if ($request->ajax()) {
        return response()->json([
            'data' => $items->items(),
            'links' => $items->links()->render()
        ]);
    }

    return view('item.index', compact('items', 'search','criticalstock'));
    }

 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required'
        ]);

        $item = new item;

        $item->title = $request->title;

        
if ($item->save()) {
    return back()->with('success', 'تمت إضافة الصنف بنجاح');
}

return back()->with('error', 'حدث خطأ أثناء إضافة الصنف');

          }



public function lastPrices(Request $request){



    $item_id = $request->item_id;
    $customer_id = $request->customer_id;
 

$last_sale_price = d_invoice::where('item_id', $item_id)
    ->whereHas('invoice', function ($q) use ($customer_id) {
        $q->where('customer_id', $customer_id)
          ->where('type', 'sale');
    })
    ->latest('invoice_id')
    ->value('price') ?? 0;



$last_buy_price = d_invoice::where('item_id', $item_id)
    ->whereHas('invoice', function ($q) use ($customer_id) {
        $q->where('customer_id', $customer_id)
          ->where('type', 'buy');
    })
    ->latest('invoice_id')
    ->value('price') ?? 0;

  
    return response()->json([
        'last_sale_price'=> $last_sale_price,
        'last_buy_price'=> $last_buy_price,

    ]);



    


    }


    public function item_invoices($id){

    $invoices = invoice::whereHas('d_invoice', function ($q) use($id){

    $q->where('item_id',$id);

    })
    ->with([
        'customer:id,name',
        'user:id,name',
        'd_invoice'=>function ($query) use ($id) {
        $query->where('item_id', $id);
    }
    ])
    ->paginate(25);


    return response()->json([
        'data'=>$invoices->items(),
        'links'=>$invoices->links()->render()
    ]);


    }



    public function item_invoices_customers($id , $customer_id){

        $invoices = invoice::whereHas('d_invoice', function ($q) use($id){

    $q->where('item_id',$id);

    })->whereHas('customer' , function($q) use($customer_id){
        $q->where('id',$customer_id);
    })
    ->with([
    'customer:id,name',
        'd_invoice'=>function ($query) use ($id) {
        $query->where('item_id', $id);
    }
    ])
    ->paginate(10);


    return response()->json([
        'data'=>$invoices->items(),
        'links'=>$invoices->links()->render()
    ]);

    }






    /**
     * Display the specified resource.
     */
    public function show(item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
            'item_id'=>'required|exists:items,id',
            'title'=>'required'
        ]);
        
        $item_id = $request->item_id;
        $title = $request->title;

        $item = item::findOrFail($item_id);

        $item->title = $title;

        if($item->save()){
            return back()->with('success' , 'تم تعديل بيانات الصنف بنجاح');
        }

        return back()->with('error' , 'خطا اثناء تعديل بيانات الصنف');
        



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(item $item)
    {
        //
    }


public function search(Request $request)
{
    if ($request->type == 'sale') {

        $items = item::where('title', 'LIKE', "%{$request->search}%")
            ->where('qty', '>', 0)
            ->limit(10)
            ->get(['id', 'title', 'qty']);

    } else {

        $items = item::where('title', 'LIKE', "%{$request->search}%")
            ->limit(10)
            ->get(['id', 'title', 'qty']);
    }

    return response()->json([
        'data' => $items
    ]);
}
}
