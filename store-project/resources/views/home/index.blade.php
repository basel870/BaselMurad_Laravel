@extends('layouts.front')

@section('content')
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true"
                aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <svg class="bd-placeholder-img" width="100%" height="100%" style="height: 17rem;"
                    xmlns="http://www.w3.org/2000/svg" aria-hidden="true" preserveAspectRatio="xMidYMid slice"
                    focusable="false">
                    <rect width="100%" height="100%" fill="#777" />
                </svg>

                <div class="container">
                    <div class="carousel-caption text-start" style="bottom: 120px;">
                        <h1>Welcome to Our Store.</h1>
                        <p>Discover our products and find what you need.</p>
                        <p>
                            <a class="btn btn-lg btn-primary" href="#products">
                                Explore Products
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <rect width="100%" height="100%" fill="#777" />
                </svg>

                <div class="container">
                    <div class="carousel-caption" style="bottom: 120px;">
                        <h1>Discover Our Products.</h1>
                        <p>Browse our available products and explore their details.</p>
                        <p>
                            <a class="btn btn-lg btn-primary" href="#products">
                                Browse Products
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <div class="carousel-item">
                <svg class="bd-placeholder-img" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true" preserveAspectRatio="xMidYMid slice" focusable="false">
                    <rect width="100%" height="100%" fill="#777" />
                </svg>

                <div class="container">
                    <div class="carousel-caption text-end" style="bottom: 120px;">
                        <h1>Find What You Need.</h1>
                        <p>Explore our store and discover products in different categories.</p>
                        <p>
                            <a class="btn btn-lg btn-primary" href="#products">
                                View Products
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container marketing" id="products">

        <div class="row">
            @foreach ($products as $product)
                <div class="col-lg-4">
                    @if ($product->image)
                        <div style="width: 140px; height: 140px; overflow: hidden; border-radius: 8px;">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                style="width: 100%; height: 100%; object-fit: contain; display: block;">
                        </div>
                    @else
                        <div
                            style="
                            width: 140px;
                            height: 140px;
                            background: #f1f3f5;
                            border: 1px solid #dee2e6;
                            border-radius: 8px;
                            color: #adb5bd;">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif

                    <h2 class="mt-2">{{ $product->name }}</h2>
                    <p>{{ $product->description }}</p>
                    <p>
                        <a class="btn btn-secondary" href="#">
                            View details &raquo;
                        </a>
                    </p>
                </div>
            @endforeach
        </div>

        <hr class="featurette-divider">

    </div>
@endsection
