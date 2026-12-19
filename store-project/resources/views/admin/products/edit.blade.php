@extends('layouts.admin')
@section('content')
    <div class="py-3">
        <form action="{{ route('product_update', $product->id) }}" method="post">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="nameFormControlInput" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ $product->name }}">
            </div>

            <div class="mb-3">
                <label for="quantityFormControlInput" class="form-label">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ $product->quantity }}">
            </div>

            <div class="mb-3">
                <label for="priceFormControlInput" class="form-label">Price</label>
                <input type="number" class="form-control" id="price" value="{{ $product->price }}" name="price">
            </div>

            <div class="mb-3">
                <label for="descriptionFormControlTextarea" class="form-label">Product Description</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ $product->description }}</textarea>
            </div>

            <div class="mb-3">
                <label for="descriptionFormControlTextarea" class="form-label">Choose Category</label>
                <select class="select-control" name="category" id="category">
                    <option value="{{ $category_name->id }}">{{ $category_name->name }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>



            <div class="mb-3">
                <input type="submit" value="Save" class="btn btn-info">
            </div>
        </form>
    </div>
@endsection
