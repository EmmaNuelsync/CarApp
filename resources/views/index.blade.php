@extends('cars.app')

@section('content')
<div class="container-fluid py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="container" style="max-width: 100%;">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold text-black mb-3">Cars Collection</h1>
                <a href="cars/create" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus-circle"></i> Add a New Car &rarr;
                </a>
            </div>
        </div>

        <!-- Cars Grid -->
        <div class="row g-4 justify-content-center">
            @foreach ($cars as $car)
                <div class="col-12 col-lg-10">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <!-- Main Content Row -->
                            <div class="row align-items-center">
                                <!-- Car Info -->
                                <div class="col-12 col-md-4">
                                    <div class="mb-3">
                                        <span class="badge bg-primary fs-5 px-3 py-2 mb-3">{{ $car->founded }}</span>
                                        <h1 class="card-title fw-bold text-dark">{{ $car->name }}</h1>
                                    </div>
                                </div>
                                
                                <!-- Car Image -->
                                <div class="col-12 col-md-8 text-center">
                                    <img src="{{ asset($car->image) }}" 
                                         alt="{{ $car->name }}" 
                                         class="img-fluid rounded shadow-sm w-100"
                                         style="height: 768px; width: 100%; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <p class="card-text text-muted">{{ $car->description }}</p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="cars/{{ $car->id }}/edit" class="btn btn-outline-primary btn-lg px-4">
                                            <i class="fas fa-edit"></i> Edit &rarr;
                                        </a>
                                        <form action="cars/{{ $car->id }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="btn btn-outline-danger btn-lg px-4" 
                                                    onclick="return confirm('Are you sure you want to delete this car?')">
                                                <i class="fas fa-trash"></i> Delete &rarr;
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

<!-- Pagination -->
<div class="row mt-5">
    <div class="col-12">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-lg justify-content-center mb-0">
                {{-- Previous Button --}}
                <li class="page-item {{ $cars->onFirstPage() ? 'disabled' : '' }}">
                    <a class="page-link text-black" href="{{ $cars->previousPageUrl() }}" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>

                {{-- Page Numbers --}}
                @for ($i = 1; $i <= $cars->lastPage(); $i++)
                    <li class="page-item {{ $cars->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link text-black" href="{{ $cars->url($i) }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                {{-- Next Button --}}
                <li class="page-item {{ !$cars->hasMorePages() ? 'disabled' : '' }}">
                    <a class="page-link text-black" href="{{ $cars->nextPageUrl() }}" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>
</div>

<!-- Add Bootstrap Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
    }
    
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
    }
    
    .img-fluid {
        max-width: 100%;
        height: auto;
    }
</style>
@endsection