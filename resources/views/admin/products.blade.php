<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Produk - DamStore</title>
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
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white">
                        <h3 class="mb-0">Data Produk</h3>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('admin.products.add') }}" class="btn btn-success mb-3">
                            <i class="fas fa-plus me-2"></i> Tambah Produk
                        </a>
                        
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th width="60px">No</th>
                                        <th>Kategori</th>
                                        <th>Nama Produk</th>
                                        <th>Harga</th>
                                        <th>Rating</th>
                                        <th>Gambar</th>
                                        <th>Status</th>
                                        <th width="150px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $product->category->category_name ?? '-' }}</td>
                                        <td>{{ $product->product_name }}</td>
                                        <td>Rp {{ number_format($product->product_price, 0, ',', '.') }}</td>
                                        <td>
                                            @if($product->average_rating > 0)
                                                {{ number_format($product->average_rating, 1) }} ★
                                            @else
                                                Belum ada rating
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ asset('images/menu/' . $product->product_image) }}" target="_blank" class="d-block">
                                                <img src="{{ asset('images/menu/' . $product->product_image) }}" width="50px" class="img-thumbnail">
                                            </a>
                                        </td>
                                        <td>{{ $product->product_status == 0 ? 'Tidak Aktif' : 'Aktif' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.products.edit', $product->product_id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.products.delete', $product->product_id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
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