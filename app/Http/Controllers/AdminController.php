<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $usertype = Auth::user()->usertype;

        if ($usertype == 'user') {
            return view('dashboard');
        } elseif ($usertype == 'admin') {
            return view('admin.index');
        }

        return redirect()->back();
    }
    public function home()
    {
        return view('home.index');
    }
}
