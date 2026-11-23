<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class AuthController extends Controller
{
    public function login(){
    return view('user.login');

    }

    public function check(Request $request){

    $request->validate([
'name'=>'required',
'password'=>'required'
    ]);


    $credentials =[
'name'=> $request->name,
'password'=> $request->password
    ];


  if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    return back()->withErrors([
        'name' => 'اسم المستخدم أو كلمة المرور غير صحيحة'
    ])->onlyInput('name');



    
    }


    public function register(){
        return view('user.register');
    }

   public function store(Request $request){

            $request->validate([
                'name'=>'required',
                'password' => 'required|string|min:4|confirmed'
            ]);

            $user = User::create([
                'name'=> $request->name,  
                'password' => Hash::make($request->password)
            ]);


            return  redirect('/');

   }

   public function index(){


$users = User::whereIn('id', function ($query) {
    $query->select('user_id')
        ->from('sessions')
        ->whereNotNull('user_id')
        ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp);
})->where('id' , '!=' , Auth::id())->get();


    $users2 = User::where('id','!=' , Auth::id())->get();

    return view('peremission.index' , compact('users','users2'));
   }

   public function adduser(Request $request){
  $request->validate([
        'name' => 'required|string|max:255',
        'password' => 'required|string|min:4',
    ]);

   
   $user = new User();
$user->name=$request->name;
$user->admin = $request->boolean('admin');
$user->payments = $request->boolean('payments');
$user->invoices = $request->boolean('invoices');
$user->password=Hash::make($request->password);




    $user->save();

    return back()->with('success', 'تم إضافة المستخدم بنجاح.');
  
   }

   public function updateuser(Request $request){

   $request->validate([
    'id'=>'required|exists:users,id',
    'name'=>'required|string',
    'password' => 'nullable|string|min:4',
   ]);

   $user = User::findOrFail($request->id);


    $user->name = $request->name;

    $user->invoices = $request->boolean('invoices');

    $user->payments = $request->boolean('payments');

    $user->admin = $request->boolean('admin');


    if($request->filled('password')){
    $user->password = Hash::make($request->password);
    }


    $user->save();

    return back()->with('success', 'تم تحديث بيانات الموظف بنجاح.');



   }


   public function logout(){

   Auth::logout();

   return back();

   }

   public function forcelogout($id){

    $user = User::findOrFail($id);

    DB::table('sessions')->where('user_id', $user->id)->delete();

    return back()->with('success', 'تم تسجيل خروج المستخدم بنجاح.');

   }

   public function deleteuser($id){

   $user = User::findOrFail($id);

   $user->delete();

   return back()->with('success','تم حذف المستخدم بنجاح');

   }

}
