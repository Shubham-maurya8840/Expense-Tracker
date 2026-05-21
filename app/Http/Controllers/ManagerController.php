<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;

class ManagerController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('user','category')
        ->latest()
        ->get();

        return view('manager.claims',
        compact('expenses'));
    }

    public function approve(Request $request,$id)
    {
        $expense = Expense::findOrFail($id);

        if($expense->user_id == auth()->id()){
            return back()->with('error',
            'Cannot approve own expense');
        }

        $expense->update([
            'status'=>'approved',
            'manager_comment'=>$request->manager_comment,
            'approved_by'=>auth()->id()
        ]);

        return back();
    }

    public function reject(Request $request,$id)
    {
        $expense = Expense::findOrFail($id);

        $expense->update([
            'status'=>'rejected',
            'manager_comment'=>$request->manager_comment,
            'approved_by'=>auth()->id()
        ]);

        return back();
    }
}