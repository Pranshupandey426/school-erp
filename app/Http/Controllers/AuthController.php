<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Mail\resetpassword;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class AuthController extends Controller
{
    


public function login(Request $request)
{
    if ($request->isMethod('post')) {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // ADMIN LOGIN
        // ✅ ADMIN LOGIN (PLAIN PASSWORD)
$user = User::where('email', $request->email)->first();

if ($user && $user->password === $request->password) {

    if ($user->is_block == 1) {
        return back()->with('error', 'You are blocked by SuperAdmin');
    }

    Auth::login($user);

    $request->session()->regenerate();

    // SINGLE DEVICE LOGIN
    $user->login_token = uniqid();
    $user->save();

    session(['login_token' => $user->login_token]);

    if ($user->role == "superadmin") {
        return redirect('/superadmin/dashboard');
    }

    if ($user->role == "admin") {
        return redirect('/admin/dashboard');
    }
}

        // STAFF LOGIN
        // ✅ STAFF LOGIN (PLAIN)
$staff = \App\Models\Staff::where('email', $request->email)->first();

if ($staff && $staff->password === $request->password) {

    Auth::login($staff);

    $request->session()->regenerate();

    return redirect('/staff/dashboard')->with('success', 'Login Success!');
}

        return back()->with('error', 'Invalid email or password');
    }

    return view('auth.login');
}



//     public function register(Request $request)
// {
//     if ($request->isMethod('post')) {

//         $validatedData = $request->validate([
//             'name' => 'required|string|max:255',
//             'email' => 'required|string|email|max:255|unique:users',
//             'password' => 'required|string|min:6|confirmed',
//         ]);

//         $user = User::create([
//             'name' => $validatedData['name'],
//             'email' => $validatedData['email'],
//             'password' => Hash::make($validatedData['password']),
//             'is_block' => 0, // ✅ ADD THIS
//             'role' =>'superadmin',
//         ]);

//         Auth::login($user);

//         return redirect('/admin-login')->with('success', 'Registration successful!');
//     }

//     return view('auth.register');
// }



    public function logout(){
        Auth::logout();
        return redirect()->route('login');
    }



       public function fotgotpassword(Request $request){
          if ($request->method() == "POST") {
            $validated = $request->validate([
                'email' => 'required|email',
            ]);
                    $user = User::where('email', $request->email)->first();
            if (!empty($user)){
                $user->remember_token = Str::random(40);
                $user->save();
                Mail::to($user->email)->send(new resetpassword($user));

                return redirect()->back()->with('success','Reset Link Sent Successfully.Please Check Your Email');

            }else {
                return redirect()->back()->with('error','You have entered wrong email address');
            }
        }
         return view('auth.forgott_password');
    }

     public function ResetPassword(Request $request,$token){
        if ($request->method() == "POST") {
            $validated = $request->validate([
                'password' => 'required|min:8',
                'confirm_password' => 'required|same:password',
            ]);
            if ($request->password ==  $request->confirm_password) {
                $user = User::GetSingleToken($token);
                $user->remember_token = Str::random(40);
                $user->password = $request->password;
$user->plain_password = $request->password;
                $user->codeid = $request->password;
                $user->save();
                return redirect('/admin-login')->with('success','Password Changed Successfully. Please login now.');
                // return response()->json(['success' => 'Password Reset Successfully']);
            }else {
                return redirect()->back()->with('error','Password not matched. Please try again..');
            }
        }
        $user = User::GetSingleToken($token);
        if (!empty($user)){
            $data['tittle'] = "Change Password";
            $data['user'] = $user;
            $data['token'] = $token;
            return view('auth.changepassword', $data);
        }else {
            abort(404);
        }
    }

    public function superadminLogin(Request $request)
{
    if ($request->isMethod('post')) {

        $credentials = $request->validate([
    'email' => ['required', 'email'],
    'password' => ['required'],
]);

     $user = User::where('email', $request->email)->first();

if ($user && $user->password === $request->password) {

    if ($user->role === 'superadmin') {
        Auth::login($user);
        return redirect('/superadmin/dashboard')->with('success', 'Login Success!');
    }

    return back()->with('error', 'Only SuperAdmin can login here');
}

        return back()->with('error', 'Invalid credentials');
    }

    return view('auth.superadmin_login'); // new view
}
}
