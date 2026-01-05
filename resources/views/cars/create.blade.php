@extends('cars.app')

@section('content')
<div class="container-fluid py-4">
    <div class="container">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="text-center">
                            <h1 class="display-5 fw-bold text-primary mb-2">Create New Car</h1>
                            <p class="text-muted fs-5">Add a new car to your collection</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading fw-bold">
                            <i class="fas fa-exclamation-triangle"></i> Please fix the following errors:
                        </h5>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form Section -->
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- Brand Name Field -->
                            <div class="mb-4">
                                <label for="name" class="form-label fw-semibold fs-5 text-dark">
                                    <i class="fas fa-car text-primary me-2"></i>Brand Name
                                </label>
                                <input type="text" 
                                       name="name" 
                                       placeholder="Enter brand name..." 
                                       id="name" 
                                       class="form-control form-control-lg border-2"
                                       value="{{ old('name') }}"
                                       required>
                                <div class="form-text text-muted">Enter the manufacturer's brand name</div>
                            </div>

                            <!-- Founded Year Field -->
                            <div class="mb-4">
                                <label for="founded" class="form-label fw-semibold fs-5 text-dark">
                                    <i class="fas fa-calendar-alt text-primary me-2"></i>Founded Year
                                </label>
                                <input type="number" 
                                       name="founded" 
                                       placeholder="Enter founding year..." 
                                       id="founded" 
                                       class="form-control form-control-lg border-2"
                                       value="{{ old('founded') }}"
                                       min="1800"
                                       max="{{ date('Y') }}"
                                       required>
                                <div class="form-text text-muted">Enter the year the company was founded</div>
                            </div>

                            <!-- Image Upload Field -->
                            <div class="mb-4">
                                <label for="image" class="form-label fw-semibold fs-5 text-dark">
                                    <i class="fas fa-image text-primary me-2"></i>Car Image
                                </label>
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="form-control form-control-lg border-2"
                                       accept="image/*">
                                <div class="form-text text-muted">Upload a high-quality image of the car</div>
                                
                                <!-- Image Preview -->
                                <div class="mt-3 text-center">
                                    <img id="imagePreview" 
                                         src="#" 
                                         alt="Image preview" 
                                         class="img-fluid rounded shadow d-none"
                                         style="max-height: 200px;">
                                </div>
                            </div>

                            <!-- Description Field -->
                            <div class="mb-4">
                                <label for="description" class="form-label fw-semibold fs-5 text-dark">
                                    <i class="fas fa-file-alt text-primary me-2"></i>Description
                                </label>
                                <textarea name="description" 
                                          id="description" 
                                          rows="5" 
                                          placeholder="Enter car description..."
                                          class="form-control border-2"
                                          >{{ old('description') }}</textarea>
                                <div class="form-text text-muted">Describe the car's features, history, or specifications</div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-grid gap-3 d-md-flex justify-content-md-end mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg px-4 me-md-2">
                                    <i class="fas fa-arrow-left me-2"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary btn-lg px-4">
                                    <i class="fas fa-plus-circle me-2"></i> Create Car &rarr;
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Bootstrap Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<!-- <script>
    // Image preview functionality
    document.getElementById('image').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('d-none');
        }
    });
</script> -->
@endsection