<?php

namespace App\Http\Controllers;

use App\Models\order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $index= order::all();
       //? pagination
       $index= order::paginate(10);
       //? sum & cont
       $sum= order::where('totalprice','=','16')->sum('totalprice');
      return $sum;

       $counter= order::where('name','Dr.')->count('name');
       return $counter;

       return view('order.index',compact('index'));
        //?
    //    $ind=order::where('name','phone');
    //    $ind=order::where('value','<','phone');
    //    $ind=order::whereIn('statues',['ok','busy']);

       //? scope
        //   $index= order::paid()->first();
        //   $index= order::Thisweek()->first();
        //   $index= order::search()->get();
        //   return $index ;

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      return view('order.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

             'name'=>'required|max:255',
                'history'=>'required',
                'totalprice'=>'required',
        ]);

        $store=new order();
        order::create([
            'name' =>$request->name ,
            'history'=> $request->history ,
            'totalprice'=>$request->totalprice
        ]);
        return redirect()->route('order.index');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
           $softD=order::onlyTrashed()->get();
            // return $softD;
            return view('softdelete',compact('softD'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $edit=order::find($id);
        return view('order.edit',compact('edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
                $update=order::find($id);
                $update->update([
                     'name' =>$request->name ,
                     'history'=> $request->history ,
                     'totalprice'=>$request->totalprice
                ]);
    }

    public function destroy($id)
    {
      $destroy=order::find($id)->delete();
      return redirect()->route('order.index');
    }

        public function restoree($id){

       order::withTrashed()
        ->where('id',$id)
        ->restore();
        return redirect()->back();
    }

        public function forcedelete($id){
        order::withTrashed()
        ->where('id',$id)
        ->forceDelete();
        return redirect()->back();
    }
}
