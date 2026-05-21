<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::where('user_id',auth()->id())
        ->latest()
        ->get();

        return view('expenses.index',compact('expenses'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('expenses.create',compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'amount'=>'required|numeric|min:1',
            'expense_date'=>'required|date|before_or_equal:today',
            'description'=>'required|min:10'
        ]);

        Expense::create([
            'user_id'=>auth()->id(),
            'category_id'=>$request->category_id,
            'amount'=>$request->amount,
            'expense_date'=>$request->expense_date,
            'description'=>$request->description,
            'receipt_note'=>$request->receipt_note,
        ]);

        return redirect()->route('expenses.index');
    }

    public function edit(Expense $expense)
    {
        if($expense->status != 'pending'){
            abort(403);
        }

        $categories = Category::all();

        return view('expenses.edit',
        compact('expense','categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        if($expense->status != 'pending'){
            abort(403);
        }

        $expense->update($request->all());

        return redirect()->route('expenses.index');
    }

    public function destroy(Expense $expense)
    {
        if($expense->status != 'pending'){
            abort(403);
        }

        $expense->delete();

        return back();
    }
}