<?php

namespace App\Http\Controllers\Tampilan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // dd($decrypted);
        // dd($encrypted);
        $title = "Dashboard";
        return view('layouts.master', compact('title'));
    }
}
