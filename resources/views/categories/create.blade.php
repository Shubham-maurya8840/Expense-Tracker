@extends('layouts.app')

@section('content')

<form method="POST"
action="{{ route('categories.store') }}">

@csrf

<div class="mb-3">
    <label>Name</label>

    <input type="text"
    name="name"
    class="form-control">
</div>

<div class="mb-3">
    <label>Monthly Limit</label>

    <input type="number"
    name="monthly_limit"
    class="form-control">
</div>

<button class="btn btn-success">
Save
</button>

</form>

@endsection