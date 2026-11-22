<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = payment::with([
        'customer:id,name',
        'user:id,name'
    ]);

    if ($request->has('type') && $request->type !== 'all') {
        $query->where('type', $request->type);
    }

    if ($request->has('name')) {
        $name = $request->name;

        $query->whereHas('customer', function ($customer) use ($name) {
            $customer->where('name', 'LIKE', "%{$name}%");
        });
    }

    $payments = $query
        ->orderByDesc('id')
        ->paginate(25)
        ->withQueryString();

    if ($request->ajax()) {
        return response()->json([
            'payments' => $payments->items(),
            'links' => $payments->links()->render(),
            'total'=>$payments->total()
        ]);
    }

    return view('payments.payment', compact('payments'));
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
        'customer_id'=>'required|integer|exists:customers,id',
        'money'=>'required|min:0',
        'type'=>'required|in:pay,Recieve'
    ]);
    
    
    $payment = new payment();

    $payment->customer_id=$request->customer_id;
    $payment->type=$request->type;
    $payment->user_id = Auth::id();
    
    if($request->type == 'pay'){
        $payment->money=$request->money;
        
    }else{
        $payment->money=$request->money * -1;
    }


    if($payment->save()){
    return back()->with('success' , 'تم تسجيل عمليه الدفع بنجاح');
    }
    return back()->with('error' , 'فشل في تسجيل العمليه ');
    

    

    }

    /**
     * Display the specified resource.
     */
    public function show(payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(payment $payment)
    {
        //
    }
}
