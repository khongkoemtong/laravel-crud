@extends('main')

@section('body')
<div class="col-md-10 p-4">
    <style>
        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 1900px;
            margin: 0 auto;
        }
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .form-header i {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .form-body {
            padding: 40px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 40px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .btn-cancel {
            border: 2px solid #6c757d;
            padding: 12px 40px;
            border-radius: 10px;
            color: #6c757d;
            font-weight: 600;
            background: white;
            transition: all 0.3s;
        }
        .btn-cancel:hover {
            background: #6c757d;
            color: white;
        }
        .radio-group {
            display: flex;
            gap: 20px;
        }
        .radio-option {
            flex: 1;
        }
        .radio-option input[type="radio"] {
            display: none;
        }
        .radio-option label {
            display: block;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
        }
        .radio-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .radio-option label:hover {
            border-color: #667eea;
        }
        .input-icon {
            position: relative;
        }
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        .input-icon .form-control {
            padding-left: 45px;
        }
        .required {
            color: #dc3545;
        }
    </style>

    <div class="container">
        <div class="form-container">
            <!-- Form Header -->
            

            <!-- Form Body -->
            <div class="form-body">

                @if (session('success'))
                <div class="alert alert-success">
                    {{session('success')}}
                </div>

                @endif
                <form action="{{route('courseform_logic')}}" method="POST" id="courseForm">
                    @csrf

                    <!-- Course Name Field -->
                    <div class="mb-4">
                        <label for="name" class="form-label">
                            Course Name <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-book"></i>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                placeholder="Enter course name (e.g., Mathematics 101)"
                                required
                            >
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Course Level Field -->
                    <div class="mb-4">
                        <label class="form-label">
                            Course Level <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="beginner" name="gender" value="beginner" 
                                    {{ old('gender') == 'beginner' ? 'checked' : '' }} required>
                                <label for="beginner">
                                    <i class="fas fa-star me-2"></i>Beginner
                                </label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="intermediate" name="gender" value="intermediate"
                                    {{ old('gender') == 'intermediate' ? 'checked' : '' }} required>
                                <label for="intermediate">
                                    <i class="fas fa-star-half-alt me-2"></i>Intermediate
                                </label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="advanced" name="gender" value="advanced"
                                    {{ old('gender') == 'advanced' ? 'checked' : '' }} required>
                                <label for="advanced">
                                    <i class="fas fa-award me-2"></i>Advanced
                                </label>
                            </div>
                        </div>
                        @error('gender')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Duration (in hours) Field -->
                    <div class="mb-4">
                        <label for="age" class="form-label">
                            Duration (Hours) <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-clock"></i>
                            <input 
                                type="text" 
                                class="form-control " 
                                id="age" 
                                name="age" 
                                value="{{ old('age') }}"
                                placeholder="Enter duration in hours"
                                min="1"
                                max="500"
                                required
                            >
                        </div>
                        <small class="text-muted">Total course duration in hours</small>
                       
                    </div>

                    <!-- Course Code Field -->
                    <div class="mb-4">
                        <label for="phone" class="form-label">
                            Course Code <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-hashtag"></i>
                            <input 
                                type="text" 
                                class="form-control @error('phone') is-invalid @enderror" 
                                id="phone" 
                                name="phone" 
                                value="{{ old('phone') }}"
                                placeholder="Enter course code"
                                pattern="[A-Z0-9]{3,15}"
                                required
                            >
                        </div>
                        <small class="text-muted">Example: CS101, MATH202, ENG301</small>
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit flex-fill">
                            <i class="fas fa-save me-2"></i>Create Course
                        </button>
                        <a href="" class="btn btn-cancel flex-fill text-center">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Form validation
    (function () {
        'use strict'
        var forms = document.querySelectorAll('#courseForm')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    // Course code formatting (uppercase alphanumeric only)
    document.getElementById('phone').addEventListener('input', function(e) {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });
</script>
@endpush
@endsection