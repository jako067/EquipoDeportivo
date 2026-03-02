<?php

namespace App\Http\Controllers;


use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class SalesController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        if(!Auth::user()->rol=='vip'){
            return view('index');
        }
        $sales = Sale::get();
        return view('sales.index', compact('sales'));
    }
}
