<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function login(){

        if(Auth::check()){
            if(Auth::user()->role == 'admin'){
                return redirect('/admin')->with('message','berhasil login sebagai admin');
            }elseif(Auth::user()->role == 'user'){
                return redirect('/attendance')->with('message','berhasil login sebagai user');
            }

        }else{
            return view('auth.login')->with('message','gagal login');
        }
    }

    public function actionLogin(Request $request){
    $credensial = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(Auth::attempt($credensial)) {
            if(Auth::user()->role == 'admin'){
                return redirect('/admin')->with('message','berhasil login sebagai admin');
            }elseif(Auth::user()->role == 'user'){
                return redirect('/attendance')->with('message','berhasil login sebagai user');
            }
        }else{
            return redirect()->back()->with('message','email dan password tidak sesuai');
        }
    }

    public function logout(){
        Auth::logout();
        return redirect('/')->with('message','berhasil logout');
    }

    public function index(){
        $attendance = Attendance::all();
        return view('attendance', compact('attendance'));
    }

     // TAMPIL DATA ATTENDANCE (ADMIN)
    public function table()
    {
        $attendances = Attendance::with('user')->latest()->get();

        return view('livewire.admin.attendance.', compact('attendances'));
    }
}

