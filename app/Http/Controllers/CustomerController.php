<?php

namespace App\Http\Controllers;
use App\Models\payment;
use Illuminate\Support\Facades\Log;
use App\Models\customer;
use App\Models\invoice;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $search = $request->search;


$customers = customer::where('name', 'LIKE', "%{$search}%")

    ->select('customers.*')

    ->addSelect([
        'total' => invoice::selectRaw('SUM(total)')
            ->whereColumn('customer_id', 'customers.id')
            ->whereIn('type', ['sale', 'buy'])
            ->whereNull('deleted_at')
    ])    ->addSelect([
        'money' => payment::selectRaw('SUM(money)')
            ->whereColumn('customer_id', 'customers.id')
            ->whereIn('type', ['Recieve', 'pay'])
            ->whereNull('deleted_at')
    ])
    ->orderBy('id', 'asc')
    ->paginate(25)
    ->withQueryString();    return view('customers.index', compact('customers'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([
            'name'=>'required'
        ]);


        $customer = new customer;
        $customer->name = $request->name;
        $customer->phone = $request->phone;        
        $customer->address = $request->address;

    if($customer->save()){
    return back()->with('success' , 'تمت اضافه العميل بنجاح');
    }
    return back()->with('error' , 'حدث خطاء اثناء اضافه العميل');



    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        
    $customer = customer::where('id' , $id)
    ->with(['invoices','payments'])
    ->firstOrFail();
        
    return response()->json([
        'data'=>$customer
    ]);
        


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(customer $customer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $request->validate([
        'customer_id:integer|min:1|exists:customers,id',
        'name'=>'required|string',
        ]);

        $id = $request->customer_id;

        $customer = customer::findOrFail($id);

        $customer->name=$request->name;
        $customer->phone=$request->phone;
        $customer->address=$request->address;

        if ($customer->save()) {
            return back()->with('success','تم تعديل بيانات العميل بنجاح');
        }
        return back()->with('error','خطا اثناء تعديل بيانات العميل');
        
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(customer $customer)
    {
        //
    }


public function search(Request $request)
{


    $customer = $request->search;

    $customers = customer::where('name', 'LIKE', "%{$customer}%")
        ->limit(10)
        ->get(['id', 'name']);

    return response()->json([
        'data' => $customers
    ]);
}
}
