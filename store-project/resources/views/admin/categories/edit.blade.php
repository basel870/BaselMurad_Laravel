@extends('layouts.admin')
@section('content')
    <div class="py-3">
        <form action="{{ route('categories_update', $category->id) }}" method="post">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="nameFormControlInput" class="form-label">Category Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $category->name }}">
            </div>

            <div class="mb-3">
                <input type="submit" value="Save" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
