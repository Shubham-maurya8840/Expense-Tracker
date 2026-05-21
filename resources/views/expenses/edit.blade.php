@extends('layouts.app')

@section('content')

<form method="POST"
action="{{ route('expenses.update',$expense->id) }}">

@csrf
@method('PUT')

<div class="mb-3">

<label>Amount</label>

<input type="number"
step="0.01"
name="amount"
value="{{ $expense->amount }}"
class="form-control">

</div>

<button class="btn btn-primary">
Update
</button>

</form>

@endsection