<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;



class AdminPanelController extends Controller
{
    

     public function dashboard(){
        return view('admin.dashboard');
    }


    public function profile(){
        return view('admin.profile');
    }


     public function updateprofileadmin(Request $request){
        if($request->method() == "POST"){

             $validated = $request->validate([
                'name' => 'required',
                'email' => 'required|email',
                'phone' => 'required|digits:10'
            ]);
            $data = [
                'name'  => $request->name,
                'email'  => $request->email,
                'phone'  => $request->phone,
            ];
            $userid = Auth::user()->id;
            DB::table('users')->where('id',$userid)->update($data);
            return redirect()->back()->with('success','Successfully Updated.');
        }
    }



     public function change_password(Request $request){
        $validated = $request->validate([
            'currunt_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
            'new_password_confirmation' => 'required| min:6'
    ]);

    #Match The Old Password

    if(!Hash::check($request->currunt_password, auth()->user()->password)){
            return back()->with("error", "Currunt Password Doesn't match!");
    }
        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with("success", "Password changed successfully!");
    }


        public function staffdashboard(){
        return view('staffdashboard.dashboard');
    }

}
