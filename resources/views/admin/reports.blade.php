@extends('layouts.app')

@section('content')

<form method="GET">

<select name="status">

<option value="">Status</option>

<option value="pending">Pending</option>

<option value="approved">Approved</option>

<option value="rejected">Rejected</option>

</select>

<select name="category">

<option value="">Category</option>

@foreach($categories as $category)

<option value="{{ $category->id }}">
{{ $category->name }}
</option>

@endforeach

</select>

<button class="btn btn-primary">
Filter
</button>

</form>

<table class="table table-bordered mt-3">

<tr>
    <th>User</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Status</th>
</tr>

@foreach($expenses as $expense)

<tr>

<td>{{ $expense->user->name }}</td>

<td>{{ $expense->category->name }}</td>

<td>{{ $expense->amount }}</td>

<td>{{ $expense->status }}</td>

</tr>

@endforeach

</table>

@endsection