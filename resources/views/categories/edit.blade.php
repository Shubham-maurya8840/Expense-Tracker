@extends('layouts.app')

@section('content')

<form method="POST"
action="{{ route('categories.update',$category->id) }}">

@csrf
@method('PUT')

<div class="mb-3">
    <label>Name</label>

    <input type="text"
    name="name"
    value="{{ $category->name }}"
    class="form-control">
</div>

<div class="mb-3">
    <label>Monthly Limit</label>

    <input type="number"
    name="monthly_limit"
    value="{{ $category->monthly_limit }}"
    class="form-control">
</div>

<button class="btn btn-primary">
Update
</button>

</form>

@endsection