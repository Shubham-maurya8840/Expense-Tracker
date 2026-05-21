<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Category;

class AdminController extends Controller
{
    public function reports(Request $request)
    {
        $query = Expense::query();

        if($request->status){
            $query->where('status',$request->status);
        }

        if($request->category){
            $query->where('category_id',$request->category);
        }

        if($request->month){
            $query->whereMonth('expense_date',$request->month);
        }

        $expenses = $query->latest()->get();

        $categories = Category::all();

        return view('admin.reports',
        compact('expenses','categories'));
    }
}