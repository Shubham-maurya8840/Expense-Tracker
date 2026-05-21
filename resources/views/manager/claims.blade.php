@extends('layouts.app')

@section('content')

<table class="table table-bordered">

<tr>
    <th>User</th>
    <th>Category</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@foreach($expenses as $expense)

<tr>

<td>{{ $expense->user->name }}</td>

<td>{{ $expense->category->name }}</td>

<td>{{ $expense->amount }}</td>

<td>{{ $expense->status }}</td>

<td>

@if($expense->status == 'pending')

<form method="POST"
action="{{ route('manager.approve',$expense->id) }}">

@csrf

<input type="text"
name="manager_comment"
placeholder="Comment">

<button class="btn btn-success btn-sm">
Approve
</button>

</form>

<form method="POST"
action="{{ route('manager.reject',$expense->id) }}">

@csrf

<input type="text"
name="manager_comment"
placeholder="Comment">

<button class="btn btn-danger btn-sm">
Reject
</button>

</form>

@endif

</td>

</tr>

@endforeach

</table>

@endsection