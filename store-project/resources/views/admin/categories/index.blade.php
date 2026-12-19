@extends('layouts.admin')
@section('content')
    <div>
        <a href="{{ route('categories_create') }}" class="btn btn-secondary my-3">Add New Category</a>
        <div style="height: 350px; display: flex; flex-direction: column;">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th>Events</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $key => $category)
                        <tr>
                            <th>{{ ++$key }}</th>
                            <td>{{ $category->name }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <a href="{{ route('categories_delete', $category->id) }}" class="btn btn-danger">Delete</a>
                                <a href="{{ route('categories_edit', $category->id) }}" class="btn btn-info">Edit</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $categories->links() }}
    </div>
@endsection
