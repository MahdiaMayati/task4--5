<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class QuerybilderOrderController extends Controller
{
        public function index()
    {

           $index=DB::table('orders')->get();
           return view('order.index',compact('index'));


    }


}
