@extends('layouts.admin')
@section('content')
    <div class="py-2">
        <form action="{{ route('categories_store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="nameFormControlInput" class="form-label">Category Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Category name">
            </div>

            <div class="mb-3">
                <input type="submit" value="save" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
