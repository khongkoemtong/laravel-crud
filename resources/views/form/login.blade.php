<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - EduManage</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>
    /* Full screen and center */
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0 15px;
    }

    /* Login card */
    .login-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 400px; /* smaller width */
        padding: 0;
        overflow: hidden;
        animation: slideUp 0.5s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 20px;
        text-align: center;
    }

    .login-header i {
        font-size: 50px;
        margin-bottom: 10px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .login-header h2 {
        margin: 0;
        font-weight: 700;
        font-size: 22px;
    }

    .login-header p {
        margin: 5px 0 0 0;
        font-size: 14px;
        opacity: 0.9;
    }

    .login-body {
        padding: 30px 20px;
    }

    .form-label {
        font-weight: 600;
        font-size: 14px;
    }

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
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }

    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #999;
    }

    .password-toggle:hover {
        color: #667eea;
    }

    .remember-forgot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 15px 0;
        font-size: 13px;
    }

    .btn-login {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 12px;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        width: 100%;
        font-size: 15px;
        transition: all 0.3s;
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .divider {
        text-align: center;
        margin: 20px 0;
        position: relative;
        font-size: 13px;
    }

    .divider::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 100%;
        height: 1px;
        background: #e0e0e0;
        z-index: 0;
    }

    .divider span {
        background: white;
        padding: 0 10px;
        position: relative;
        z-index: 1;
        color: #999;
    }

    .register-link {
        text-align: center;
        margin-top: 10px;
        font-size: 13px;
        color: #666;
    }

    .register-link a {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
    }

    .register-link a:hover {
        color: #764ba2;
    }

    .alert {
        border-radius: 12px;
        margin-bottom: 15px;
        border: none;
        font-size: 13px;
    }

</style>
</head>
<body>
<div class="login-container">
    <div class="login-header">
        <i class="fas fa-graduation-cap"></i>
        <h2>Welcome Back!</h2>
        <p>Login to your EduManage account</p>
    </div>
            <div class="login-body">
             @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('error') }}
            </div>
         @endif

       
        @if(session('teacher'))
            <div class="alert alert-warning">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('teacher') }}
            </div>
        @endif

        @if (session('success'))
        <div class="alert alert-success">
            {{session('success')}}

        </div>
            
        @endif

       

        <form action="{{route('login_logic')}}" method="POST" id="loginForm">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <div class="input-group-custom">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                        id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required autofocus>
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group-custom">
                   
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                        id="password" name="password" placeholder="Enter your password" required>
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="remember-forgot">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>
                <a href="" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-login" id="loginBtn">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </form>

        <div class="divider"><span>OR</span></div>

        <div class="register-link">
            Don't have an account? <a href="{{route('registerpage')}}">Create Account</a>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function() { alert.remove(); }, 500);
        });
    }, 5000);
</script>
</body>
</html>
