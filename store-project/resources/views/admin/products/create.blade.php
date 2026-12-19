@extends('layouts.admin')
@section('content')
    <div class="py-2">
        <form action="{{ route('product_store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="nameFormControlInput" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="product name">
            </div>

            <div class="mb-3">
                <label for="quantityFormControlInput" class="form-label">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="product quantity">
            </div>

            <div class="mb-3">
                <label for="priceFormControlInput" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" name="price" placeholder="product price">
            </div>

            <div class="mb-3">
                <label for="descriptionFormControlTextarea" class="form-label">Description about the product</label>
                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
            </div>

            <div class="mb-3">
                <label for="categoryFormControlTextarea" class="form-label">Choose Category</label>
                <select class="select-control" name="category" id="category">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <input type="submit" value="save" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
