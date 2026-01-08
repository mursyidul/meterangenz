<?php

namespace App\Http\Controllers\Tampilan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index()
    {
        $title = "Income";
        return view('income.data_income', compact('title'));
    }
}
