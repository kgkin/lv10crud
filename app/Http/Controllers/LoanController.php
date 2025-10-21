<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use Illuminate\Http\Hashids;
use App\Models\Loan;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    { 
        //$loans = Loan::table('loans')->simplePaginate(5);
       $loans = Loan::orderBy('created_at', 'desc')->paginate(5);
        //$loans = Loan::all();
        //return $loans;
        return view('loan.index',compact('loans'));
    }
    public function search(Request $request)
    {
        //$loans_paginate = Loan::paginate(5);
        $search = $request->search;
        $loans = Loan::where(function($query) use ($search)
        { 
            $query->where('name','like',"$search");
            //->orwhere('name','like',"%$search%");
        })->paginate(5);
        return view('loan.index',compact('loans','search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('loan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'total_amount' => 'required',
            'remark' => 'required'
        ]);
        Loan::create([
            'name'=>$request->name,
            'total_amount'=>$request->total_amount,
            'remark'=>$request->remark
        ]);
        return redirect('/loans')->with('successAlert','You Have Successfuly Created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //dd("he i am work;");
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $loan = Loan::find($id);
        //dd($loan);
        return view('loan.edit',compact('loan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'total_amount' => 'required',
            'remark' => 'required'
        ]);
        Loan::find($id)->update([
            'name'=>$request->name,
            'total_amount'=>$request->total_amount,
            'remark'=>$request->remark
        ]);
        return redirect ('/loans')->with('successAlert','You Have Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

       // $id=Hashids::decode($id);
        //$id = implode(',', $id);
        //$loan = Loan::findOrFail($id);
        $loan = Loan::where('id',$id)->first();
         $loan->delete();
         return redirect()->to('/loans');

         //return back()->with('success', 'Subscription Plan has been deleted');

       // $loans = Loan::find($id)->delete();
        //return view('loan.index');
        //return view('loan.index',['page'=>$request->page],compact('$loans'));
        //return redirect('/loans')->with('successAlert','You Have Successfuly Deleted');
        //return redirect()->route('loan.index', ['page'=>$request->page]);
    }
}
