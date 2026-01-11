<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Admin - Qavi Coffee</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-register {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 30px;
            text-align: center;
        }
        .brand-logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: #667eea;
            font-size: 36px;
        }
    </style>
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card-register">
                    <div class="register-header">
                        <div class="brand-logo">
                            <i class="fas fa-coffee"></i>
                        </div>
                        <h2>QAVI COFFEE</h2>
                        <p class="mb-0">Register Admin</p>
                    </div>
                    
                    <div class="card-body p-4">
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('admin.register.process') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="admin_name" class="form-label">
                                    <i class="fas fa-user me-2"></i>Nama Lengkap
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('admin_name') is-invalid @enderror" 
                                       id="admin_name" 
                                       name="admin_name" 
                                       value="{{ old('admin_name') }}" 
                                       placeholder="Masukkan nama lengkap" 
                                       required autofocus>
                                @error('admin_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user-circle me-2"></i>Username
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('username') is-invalid @enderror" 
                                       id="username" 
                                       name="username" 
                                       value="{{ old('username') }}" 
                                       placeholder="Masukkan username" 
                                       required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                                <input type="password" 
                                       class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Masukkan password" 
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="admin_telp" class="form-label">
                                    <i class="fas fa-phone me-2"></i>No HP
                                </label>
                                <input type="text" 
                                       class="form-control form-control-lg @error('admin_telp') is-invalid @enderror" 
                                       id="admin_telp" 
                                       name="admin_telp" 
                                       value="{{ old('admin_telp') }}" 
                                       placeholder="Masukkan nomor HP" 
                                       required>
                                @error('admin_telp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="admin_email" class="form-label">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </label>
                                <input type="email" 
                                       class="form-control form-control-lg @error('admin_email') is-invalid @enderror" 
                                       id="admin_email" 
                                       name="admin_email" 
                                       value="{{ old('admin_email') }}" 
                                       placeholder="Masukkan email" 
                                       required>
                                @error('admin_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Register
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.login') }}" class="text-decoration-none">Sudah punya akun? Login</a>
                        </div>
                    </div>
                    
                    <div class="card-footer text-center py-3">
                        <small class="text-muted">&copy; {{ date('Y') }} Qavi Coffee Shop. Hak Cipta Dilindungi.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                try { const bsAlert = new bootstrap.Alert(alert); bsAlert.close(); } catch(e){}
            });
        }, 5000);
    </script>
</body>
</html>