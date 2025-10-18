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
                <form action="" method="POST" id="teacherForm">
                    @csrf

                    <!-- Name Field -->
                    <div class="mb-4">
                        <label for="name" class="form-label">
                            Full Name <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input 
                                type="text" 
                                class="form-control @error('name') is-invalid @enderror" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                placeholder="Enter teacher's full name"
                                required
                            >
                        </div>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Gender Field -->
                    <div class="mb-4">
                        <label class="form-label">
                            Gender <span class="required">*</span>
                        </label>
                        <div class="radio-group">
                            <div class="radio-option">
                                <input type="radio" id="male" name="gender" value="male" 
                                    {{ old('gender') == 'male' ? 'checked' : '' }} required>
                                <label for="male">
                                    <i class="fas fa-mars me-2"></i>Male
                                </label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="female" name="gender" value="female"
                                    {{ old('gender') == 'female' ? 'checked' : '' }} required>
                                <label for="female">
                                    <i class="fas fa-venus me-2"></i>Female
                                </label>
                            </div>
                            <div class="radio-option">
                                <input type="radio" id="other" name="gender" value="other"
                                    {{ old('gender') == 'other' ? 'checked' : '' }} required>
                                <label for="other">
                                    <i class="fas fa-genderless me-2"></i>Other
                                </label>
                            </div>
                        </div>
                        @error('gender')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Age Field -->
                    <div class="mb-4">
                        <label for="age" class="form-label">
                            Age <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-calendar-alt"></i>
                            <input 
                                type="number" 
                                class="form-control @error('age') is-invalid @enderror" 
                                id="age" 
                                name="age" 
                                value="{{ old('age') }}"
                                placeholder="Enter age"
                                min="22"
                                max="70"
                                required
                            >
                        </div>
                        @error('age')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone Field -->
                    <div class="mb-4">
                        <label for="phone" class="form-label">
                            Phone Number <span class="required">*</span>
                        </label>
                        <div class="input-icon">
                            <i class="fas fa-phone"></i>
                            <input 
                                type="tel" 
                                class="form-control @error('phone') is-invalid @enderror" 
                                id="phone" 
                                name="phone" 
                                value="{{ old('phone') }}"
                                placeholder="Enter phone number"
                                pattern="[0-9]{9,15}"
                                required
                            >
                        </div>
                        <small class="text-muted">Example: 0123456789</small>
                        @error('phone')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-4">
                        <button type="submit" class="btn btn-submit flex-fill">
                            <i class="fas fa-save me-2"></i>Save Teacher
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
        var forms = document.querySelectorAll('#teacherForm')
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

    // Phone number formatting
    document.getElementById('phone').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
</script>
@endpush
@endsection