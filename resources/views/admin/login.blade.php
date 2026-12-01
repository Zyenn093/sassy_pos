<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($defaultRole) && $defaultRole === 'staff' ? 'Staff' : 'Admin' }} Login - Sassy Latte</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #b45309;
            --primary-dark: #92400e;
            --accent: #c45c26;
            --bg-page: #f5f0eb;
            --bg-card: #fefdfb;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: var(--bg-page);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container { max-width: 420px; width: 100%; }
        .login-card {
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(28, 25, 23, 0.08);
            border: 1px solid #e7e5e4;
            overflow: hidden;
        }
        .login-header {
            background: #1c1917;
            color: #fafaf9;
            padding: 32px 28px;
            text-align: center;
        }
        .login-header h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 6px; }
        .login-header p { opacity: 0.85; font-size: 0.875rem; }
        .login-body { padding: 32px 28px; }
        .form-label { font-weight: 600; color: #1c1917; margin-bottom: 6px; font-size: 0.875rem; }
        .form-control {
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.9375rem;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(196, 92, 38, 0.15);
            outline: none;
        }
        .input-group { position: relative; }
        .input-group-text {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #78716c;
            cursor: pointer;
            z-index: 10;
        }
        .input-group .form-control { padding-right: 44px; }
        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 0.9375rem;
            color: white;
            width: 100%;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-login:hover { background: var(--primary-dark); color: white; }
        .alert { border-radius: 12px; border: none; padding: 12px 14px; font-size: 0.875rem; }
        .alert-danger { background: #fee2e2; color: #b91c1c; }
        .divider { text-align: center; margin: 20px 0; position: relative; }
        .divider::before { content: ''; position: absolute; left: 0; top: 50%; width: 100%; height: 1px; background: #e7e5e4; }
        .divider span { background: var(--bg-card); padding: 0 14px; position: relative; color: #78716c; font-size: 0.8125rem; }
        .back-link { text-align: center; margin-top: 18px; }
        .back-link a {
            color: #57534e;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .back-link a:hover { color: var(--accent); }
        .role-selector { display: flex; gap: 10px; margin-bottom: 22px; }
        .role-option {
            flex: 1;
            padding: 14px;
            border: 1px solid #e7e5e4;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: var(--bg-card);
            color: #57534e;
        }
        .role-option:hover { border-color: var(--accent); color: #1c1917; }
        .role-option.active {
            border-color: var(--accent);
            background: var(--accent);
            color: white;
        }
        .role-option i { font-size: 1.35rem; margin-bottom: 6px; display: block; }
        .role-option span { font-weight: 600; font-size: 0.875rem; }
        .role-option input[type="radio"] { display: none; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                @php $defaultRole = $defaultRole ?? 'admin'; @endphp
                <h2>{{ $defaultRole === 'staff' ? 'Staff Portal' : 'Admin Portal' }}</h2>
                <p>Sign in to access the dashboard</p>
            </div>
            
            <div class="login-body">
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        @foreach($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST">
                    @csrf

                    @php $defaultRole = $defaultRole ?? 'admin'; @endphp
                    <!-- Hidden role field — no selector shown -->
                    <input type="hidden" name="role" value="{{ $defaultRole }}">

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               placeholder="admin@sassylatte.com"
                               value="{{ old('email') }}"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Enter your password"
                                   required>
                            <span class="input-group-text" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>

                <div class="divider">
                    <span>or</span>
                </div>

                <div class="text-center">
                    <small class="text-muted">Need help? Contact your administrator</small>
                </div>
            </div>
        </div>

        <div class="back-link">
            <a href="{{ url('/home') }}">
                <i class="bi bi-arrow-left"></i>
                Back to Home
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
