<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location - Qavi Coffee Shop</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS File Link -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>

<body>
    <!-- HEADER -->
    <header class="header navbar navbar-expand-lg fixed-top">
        <div class="container">
            <button id="menu-btn" class="navbar-toggler" type="button">
                <i class="fas fa-bars fs-3"></i>
            </button>

            <a href="{{ route('front.index') }}" class="navbar-brand logo header-brand">
                Qavi Coffee <img src="{{ asset('images/logo.jpeg') }}" alt="">
            </a>

            <nav class="navbar-collapse collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="{{ route('front.index') }}#home" class="nav-link header-nav-link">home</a></li>
                    <li class="nav-item"><a href="{{ route('front.index') }}#about" class="nav-link header-nav-link">about</a></li>
                    <li class="nav-item"><a href="{{ route('front.index') }}#menu" class="nav-link header-nav-link">menu</a></li>
                    <li class="nav-item"><a href="{{ route('front.index') }}#review" class="nav-link header-nav-link">review</a></li>
                    <li class="nav-item"><a href="{{ route('front.index') }}#book" class="nav-link header-nav-link">booking table</a></li>
                </ul>
            </nav>

            <a href="{{ route('front.location') }}" class="btn btn-outline-primary ms-3 d-none d-lg-inline-block header-btn active">
                location
            </a>
        </div>
    </header>

    <!-- LOCATION -->
    <section class="location py-5 mt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Heading -->
                    <div class="text-center mb-5">
                        <h1 class="heading mb-3">location <span>find us here</span></h1>
                        <p class="lead text-muted fs-4">Visit our cozy coffee shop and experience the best coffee in town</p>
                    </div>

                    <!-- Address Card -->
                    <div class="card shadow-lg border-0 mb-5">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-container bg-warning rounded-circle d-flex align-items-center justify-content-center me-4" style="width: 60px; height: 60px;">
                                            <i class="fas fa-map-marker-alt text-dark fs-4"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-dark mb-2">Our Location</h3>
                                            <p class="text-muted mb-0 fs-5">
                                                <i class="fas fa-map-marker-alt text-warning me-2"></i>
                                                Jl. Bambu Kuning Raya No.203, RT.001/RW.002, Sepanjang Jaya, Kec. Rawalumbu, Kota Bks, Jawa Barat 17114
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <a href="https://www.google.com/maps/dir/?api=1&destination=Jl.+Bambu+Kuning+Raya+No.203,+RT.001/RW.002,+Sepanjang+Jaya,+Kec.+Rawalumbu,+Kota+Bks,+Jawa+Barat+17114" 
                                       target="_blank" 
                                       class="btn btn-warning btn-lg px-4">
                                        <i class="fas fa-directions me-2"></i>Get Directions
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Map Section -->
                    <div class="map-container mb-5">
                        <div class="card shadow-lg border-0">
                            <div class="card-header bg-dark text-white py-3">
                                <h4 class="mb-0"><i class="fas fa-map me-2"></i>Find Us on Google Maps</h4>
                            </div>
                            <div class="card-body p-0">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.497917020654!2d106.994312574479!3d-6.200839993723073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6993c3b8b8b8b7%3A0x8c8c8c8c8c8c8c8c!2sJl.%20Bambu%20Kuning%20Raya%20No.203%2C%20RT.001%2FRW.002%2C%20Sepanjang%20Jaya%2C%20Kec.%20Rawalumbu%2C%20Kota%20Bks%2C%20Jawa%20Barat%2017114!5e0!3m2!1sen!2sid!4v1634567890123!5m2!1sen!2sid" 
                                    width="100%" 
                                    height="450" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy"
                                    class="rounded-bottom">
                                </iframe>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Info -->
                    <div class="row g-4">
                        <!-- Transportation -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-bus text-warning fs-2 me-3"></i>
                                        <h4 class="text-dark mb-0">Transportation</h4>
                                    </div>
                                    <p class="text-muted fs-6">
                                        Easily accessible by public transportation. Multiple bus routes stop near our location. 
                                        Ample parking space available for customers.
                                    </p>
                                    <ul class="list-unstyled text-muted">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Parking available</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Motorcycle parking</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Facilities -->
                        <div class="col-lg-6">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-wifi text-warning fs-2 me-3"></i>
                                        <h4 class="text-dark mb-0">Facilities</h4>
                                    </div>
                                    <p class="text-muted fs-6">
                                        Enjoy our comfortable space with modern amenities perfect for working, studying, or relaxing.
                                    </p>
                                    <div class="row">
                                        <div class="col-6">
                                            <ul class="list-unstyled text-muted">
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Free WiFi</li>
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Power outlets</li>
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>AC rooms</li>
                                            </ul>
                                        </div>
                                        <div class="col-6">
                                            <ul class="list-unstyled text-muted">
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Comfortable seating</li>
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Clean restrooms</li>
                                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Outdoor seating</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    @include('front.partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS File Link -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>