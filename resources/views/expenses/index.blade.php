@extends('layouts.app')

@section('content')

<a href="{{ route('expenses.create') }}"
class="btn btn-primary mb-3">
Add Expense
</a>

<table class="table table-bordered">

<tr>
    <th>Category</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@foreach($expenses as $expense)

<tr>

<td>{{ $expense->category->name }}</td>

<td>{{ $expense->amount }}</td>

<td>{{ $expense->status }}</td>

<td>

@if($expense->status == 'pending')

<a href="{{ route('expenses.edit',$expense->id) }}"
class="btn btn-warning btn-sm">
Edit
</a>

<form method="POST"
action="{{ route('expenses.destroy',$expense->id) }}">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Delete
</button>

</form>

@endif

</td>

</tr>

@endforeach

</table>

@endsection