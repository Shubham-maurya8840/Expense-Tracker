@extends('layouts.app')

@section('content')

<a href="{{ route('categories.create') }}"
class="btn btn-primary mb-3">
Add Category
</a>

<table class="table table-bordered">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Monthly Limit</th>
    <th>Action</th>
</tr>

@foreach($categories as $category)

<tr>

    <td>{{ $category->id }}</td>

    <td>{{ $category->name }}</td>

    <td>{{ $category->monthly_limit }}</td>

    <td>

        <a href="{{ route('categories.edit',$category->id) }}"
        class="btn btn-warning btn-sm">
        Edit
        </a>

        <form method="POST"
        action="{{ route('categories.destroy',$category->id) }}">

            @csrf
            @method('DELETE')

            <button class="btn btn-danger btn-sm">
                Delete
            </button>

        </form>

    </td>

</tr>

@endforeach

</table>

@endsection