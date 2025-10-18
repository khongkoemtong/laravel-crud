<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - EduManage</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 20px;
    }
    *::-webkit-scrollbar{
        display: none
    }
    .register-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 500px;
        height: 100%;
        padding: 0;
        overflow: scroll;
        animation: slideUp 0.5s ease-out;
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .register-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 20px;
        text-align: center;
    }
    .register-header i {
        font-size: 45px;
        margin-bottom: 10px;
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%,100%{transform: scale(1);}
        50%{transform: scale(1.05);}
    }
    .register-header h2 { margin:0; font-weight:700; font-size:20px; }
    .register-header p { margin:5px 0 0 0; font-size:13px; opacity:0.9; }
    .register-body { padding: 40px 50px; }
    .form-label { font-weight: 600; font-size: 14px; }
    .input-group-custom {
        position: relative;
        margin-bottom: 15px;
    }
    .input-group-custom i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #999;
        z-index: 10;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 15px 12px 40px;
        border: 2px solid #e0e0e0;
        font-size: 14px;
    }
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.15);
    }
    .form-control.is-invalid {
        border-color: #dc3545;
    }
    .invalid-feedback {
        display: block;
        font-size: 12px;
        color: #dc3545;
        margin-top: 5px;
    }
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #999;
        z-index: 10;
    }
    .password-toggle:hover { color:#667eea; }
    .password-flex {
        display: flex;
        gap: 10px;
    }
    .password-flex .input-group-custom {
        flex: 1;
        margin-bottom: 0;
    }
    .btn-register {
        background: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
        border:none;
        padding:12px;
        border-radius:12px;
        color:white;
        font-weight:600;
        width:100%;
        font-size:15px;
        transition: all 0.3s;
        margin-top: 15px;
    }
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow:0 6px 20px rgba(102,126,234,0.3);
    }
    .divider { text-align:center; margin:20px 0; font-size:13px; position:relative; }
    .divider::before { content:''; position:absolute; left:0; top:50%; width:100%; height:1px; background:#e0e0e0; z-index:0; }
    .divider span { background:white; padding:0 10px; position:relative; z-index:1; color:#999; }
    .login-link { text-align:center; margin-top:10px; font-size:13px; color:#666; }
    .login-link a { color:#667eea; font-weight:600; text-decoration:none; }
    .login-link a:hover { color:#764ba2; }
    .alert { border-radius:12px; margin:20px 50px 0 50px; border:none; font-size:13px; }
    .terms-check { font-size:13px; margin:15px 0; }
    .terms-check a { color:#667eea; text-decoration:none; }
    .terms-check a:hover { color:#764ba2; }
</style>
</head>
<body>
<div class="register-container">
    <div class="register-header">
        <i class="fas fa-user-plus"></i>
        <h2>Create Account</h2>
        <p>Join EduManage today</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
   @if(session('teacher'))
    <div class="alert alert-warning">
        {{ session('teacher') }}
    </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="register-body">
        <form action="{{ route('register_logic') }}" method="POST" id="registerForm" autocomplete="off">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <div class="input-group-custom">
                    <i class="fas fa-user"></i>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}"
                           placeholder="Full Name" 
                           autocomplete="off" 
                           required>
                </div>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group-custom">
                    <i class="fas fa-envelope"></i>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           placeholder="example@gmail.com" 
                           autocomplete="off" 
                           required>
                </div>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <div class="input-group-custom">
                    <i class="fas fa-phone"></i>
                    <input type="tel" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone') }}"
                           placeholder="Phone Number" 
                           autocomplete="off" 
                           required>
                </div>
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="password-flex mb-3">
                <div class="input-group-custom">
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Password" 
                           required>
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
                <div class="input-group-custom">
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Confirm Password" 
                           required>
                    <i class="fas fa-eye password-toggle" id="togglePasswordConfirm"></i>
                </div>
            </div>
            @error('password')
                <div class="invalid-feedback d-block mb-3">{{ $message }}</div>
            @enderror

            <!-- Role Dropdown -->
            <div class="dropdown mb-3">
                <button class="btn btn-primary dropdown-toggle w-100 @error('role') border-danger @enderror" 
                        type="button" 
                        id="roleDropdown" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                    {{ old('role') ? old('role') : 'Select Role' }}
                </button>
                <ul class="dropdown-menu w-100" aria-labelledby="roleDropdown">
                    <li><a class="dropdown-item" href="#" data-value="Student">Student</a></li>
                    <li><a class="dropdown-item" href="#" data-value="Teacher">Teacher</a></li>
                </ul>
            </div>
            <input type="hidden" name="role" id="roleInput" value="{{ old('role') }}" required>
            @error('role')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror

            <div class="form-check terms-check">
                <input class="form-check-input @error('terms') is-invalid @enderror" 
                       type="checkbox" 
                       id="terms" 
                       name="terms" 
                       {{ old('terms') ? 'checked' : '' }}
                       required>
                <label class="form-check-label" for="terms">
                    I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                </label>
                @error('terms')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-user-plus me-2"></i>Create Account
            </button>
        </form>

        <div class="divider"><span>OR</span></div>
        <div class="login-link">Already have an account? <a href="{{ route('login') }}">Login Here</a></div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    // Password toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    togglePassword.addEventListener('click', function(){
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirmInput = document.getElementById('password_confirmation');
    togglePasswordConfirm.addEventListener('click', function(){
        const type = passwordConfirmInput.type === 'password' ? 'text' : 'password';
        passwordConfirmInput.type = type;
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // Allow only numbers for phone
    document.getElementById('phone').addEventListener('input', function(){
        this.value = this.value.replace(/[^0-9]/g,'');
    });

    // Role selection
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', function(e){
            e.preventDefault();
            document.getElementById('roleInput').value = this.getAttribute('data-value');
            document.getElementById('roleDropdown').textContent = this.textContent;
        });
    });
</script>
</body>
</html>