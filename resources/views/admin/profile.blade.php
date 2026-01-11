<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - DamStore</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>
<body>
    <!-- Header -->
    <header class="header py-3">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Dam<span>Store</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.profile') }}">Profil</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.categories') }}">Data Kategori</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.products') }}">Data Produk</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.transactions') }}">Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="{{ route('admin.logout') }}">Keluar</a></li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Content -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h3 class="mb-0">Profil</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.profile.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" placeholder="Nama Lengkap" class="form-control" value="{{ $admin->admin_name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="user" placeholder="Username" class="form-control" value="{{ $admin->username }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No Hp</label>
                                <input type="text" name="hp" placeholder="No Hp" class="form-control" value="{{ $admin->admin_telp }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" placeholder="Email" class="form-control" value="{{ $admin->admin_email }}" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" name="submit" class="btn btn-primary">Ubah Profil</button>
                            </div>
                        </form>
                        @if(session('success'))
                            <div class="alert alert-success mt-3">
                                {{ session('success') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-3 text-black">
        <div class="container text-center">
            <small>Copyright &copy; 2025 - Qavi Coffe.</small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>