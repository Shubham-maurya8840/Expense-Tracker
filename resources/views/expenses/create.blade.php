@extends('layouts.app')

@section('content')

<form method="POST"
action="{{ route('expenses.store') }}">

@csrf

<div class="mb-3">

<label>Category</label>

<select name="category_id"
class="form-control">

@foreach($categories as $category)

<option value="{{ $category->id }}">
{{ $category->name }}
</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Amount</label>

<input type="number"
step="0.01"
name="amount"
class="form-control">

</div>

<div class="mb-3">

<label>Date</label>

<input type="date"
name="expense_date"
class="form-control">

</div>

<div class="mb-3">

<label>Description</label>

<textarea name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Receipt Note</label>

<input type="text"
name="receipt_note"
class="form-control">

</div>

<button class="btn btn-success">
Submit
</button>

</form>

@endsection