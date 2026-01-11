<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qavi Coffee Shop</title>

    <!-- CSRF token for JS fetch -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- SWIPER -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <!-- Font Awesome CDN Link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS File Link -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="icon" href="{{ asset('images/logo.jpeg') }}" type="image/jpeg">
</head>

<body class="has-fixed-header">
    <!-- HEADER -->
    <header class="header navbar navbar-expand-lg fixed-top">
        <div class="container">
            <button id="menu-btn" class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <a href="#home" class="navbar-brand logo">Qavi Coffee <img src="{{ asset('images/logo.jpeg') }}" alt=""></a>

            <nav class="navbar-collapse collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="#home" class="nav-link">home</a></li>
                    <li class="nav-item"><a href="#about" class="nav-link">about</a></li>
                    <li class="nav-item"><a href="#menu" class="nav-link">menu</a></li>
                    <li class="nav-item"><a href="#review" class="nav-link">review</a></li>
                    <li class="nav-item"><a href="#book" class="nav-link">booking table</a></li>
                    <li class="nav-item">
                        <a href="{{ route('cart.index') }}" class="nav-link position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-count">
                                {{ array_sum(array_column(session('cart', []), 'quantity')) }}
                            </span>
                        </a>
                    </li>
                </ul>
            </nav>

            <a href="{{ route('front.location') }}" class="btn btn-outline-primary ms-3 d-none d-lg-inline-block">location</a>
        </div>
    </header>

    <!-- HOME -->
    <section class="home" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="content">
                        <h3 class="display-4 fw-bold">STAY FRESH<br>STAY CAFFEINATED</h3>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="image home-image-container">
                        <img src="{{ asset('images/home-img-1.png') }}" class="img-fluid main-home-image" alt="">
                    </div>
                </div>
            </div>
    
            <div class="image-slider text-center mt-5">
                <img src="{{ asset('images/home-brand-1.png') }}" alt="" class="mx-2">
                <img src="{{ asset('images/home-brand-2.png') }}" alt="" class="mx-2">
                <img src="{{ asset('images/home-brand-3.png') }}" alt="" class="mx-2">
            </div>
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <div class="container">
            <h1 class="heading">about us <span>why choose us</span></h1>

            <div class="row align-items-center">
                <div class="col-md-4 text-center">
                    <div class="image">
                        <img src="{{ asset('images/qavi-1.jpg') }}" alt="Qavi Coffee Shop" class="img-fluid rounded-circle">
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="content">
                        <h2 class="title h3">what's make our coffee special!</h2>
                        <p class="lead">At our café, every cup is crafted with passion and precision. We source the finest beans from sustainable farms and roast them to perfection, bringing out rich flavors and irresistible aromas. Whether it's your morning boost or an afternoon treat, our coffee promises warmth, comfort, and a little happiness in every sip.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MENU -->
    @include('front.partials.menu')

    <!-- REVIEW -->
    <section class="review" id="review">
        <div class="container">
            <h1 class="heading">reviews <span>what people say</span></h1>

            <!-- Container untuk menampilkan review -->
            <div class="review-container mb-5">
                <div class="row g-4" id="reviewsGrid">
                    @php
                        $review_count = 0;
                    @endphp
                    @foreach($reviews as $review)
                        @php
                            $hidden_class = $review_count >= 3 ? 'col-lg-6 review-item hidden-review' : 'col-lg-6 review-item';
                        @endphp
                        <div class="{{ $hidden_class }}">
                            <div class="box">
                                <h3>{{ $review->user_name }}</h3>
                                <p>"{{ $review->review_text }}"</p>
                                <div class="stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= (int)$review->rating)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                        @php
                            $review_count++;
                        @endphp
                    @endforeach
                    
                    @if($reviews->isEmpty())
                        <div class="col-12 text-center">
                            <div class="alert alert-info">
                                <h4>Belum ada review</h4>
                                <p>Jadilah yang pertama memberikan review tentang Qavi Coffee!</p>
                            </div>
                        </div>
                    @endif
                </div>
                
                <!-- Show More Button -->
                @if($review_count > 3)
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-outline-warning btn-lg" id="showMoreBtn">
                        <i class="fas fa-chevron-down me-2"></i> Show More Reviews
                    </button>
                </div>
                @endif
            </div>

            <!-- Form untuk submit review -->
            <div class="row justify-content-center mt-5">
                <div class="col-md-8 col-lg-6">
                    <div class="review-form-wrapper shadow-lg p-4 rounded bg-light">
                        <h2 class="mb-4 text-center text-warning">Berikan Review Anda</h2>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert" id="successAlert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert" id="errorAlert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        
                        <form id="review-form" action="{{ route('review.submit') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="1">
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <div class="rating-stars d-flex justify-content-center">
                                    <input type="radio" id="star-5" name="rating" value="5" required>
                                    <label for="star-5" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    
                                    <input type="radio" id="star-4" name="rating" value="4">
                                    <label for="star-4" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    
                                    <input type="radio" id="star-3" name="rating" value="3">
                                    <label for="star-3" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    
                                    <input type="radio" id="star-2" name="rating" value="2">
                                    <label for="star-2" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                    
                                    <input type="radio" id="star-1" name="rating" value="1">
                                    <label for="star-1" class="star">
                                        <i class="fas fa-star"></i>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="comment" class="form-label">Komentar</label>
                                <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Tulis komentar Anda" required></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning">Kirim Review</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BOOK -->
    <section class="book" id="book">
        <div class="container text-center">
            <h1 class="heading">booking <span>reserve a table</span></h1>

            <div class="whatsapp-container">
                <p class="fs-5">Reserve your table by contacting us on WhatsApp!</p>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success">
                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                </a>
            </div>
        </div>
    </section>

    <script src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"></script>
    <df-messenger
        intent="WELCOME"
        chat-title="Qavi-Coffe"
        agent-id="5fa6fe1b-536a-448c-874c-712e92175ab9"
        language-code="id"
    ></df-messenger>

    <!-- FOOTER -->
    <footer class="footer bg-dark text-light pt-5 pb-3">
        <div class="container">
            <div class="row g-4">
                <!-- Brand Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-brand">
                        <h3 class="text-warning fw-bold mb-3 fs-1">Qavi Coffee</h3>
                        <p class="text-light opacity-75 fs-5">Serving the finest coffee experience with passion and quality since day one.</p>
                        <div class="social-links mt-4">
                            <a href="#" class="text-light me-3 fs-4"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-light me-3 fs-4"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-light me-3 fs-4"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-light fs-4"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
    
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-warning mb-3 fs-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#home" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Home</a></li>
                        <li class="mb-2"><a href="#about" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">About</a></li>
                        <li class="mb-2"><a href="#menu" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Menu</a></li>
                        <li class="mb-2"><a href="#review" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Reviews</a></li>
                        <li class="mb-2"><a href="#book" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Booking</a></li>
                    </ul>
                </div>
    
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-warning mb-3 fs-4">Contact Info</h5>
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-warning me-3 fs-5"></i>
                            <span class="text-light opacity-75 fs-5">Jl. Bambu Kuning Raya No.203, Rawalumbu, Bekasi</span>
                        </div>
                    </div>
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope text-warning me-3 fs-5"></i>
                            <span class="text-light opacity-75 fs-5">palepijaya@gmail.com</span>
                        </div>
                    </div>
                    <div class="contact-item mb-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone text-warning me-3 fs-5"></i>
                            <span class="text-light opacity-75 fs-5">+62 812-3456-7890</span>
                        </div>
                    </div>
                </div>
    
                <!-- Opening Hours -->
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-warning mb-3 fs-4">Opening Hours</h5>
                    <div class="opening-hours">
                        <div class="time-item d-flex justify-content-between mb-2">
                            <span class="text-light opacity-75 fs-5">Monday - Friday</span>
                            <span class="text-warning fs-5">7:00 - 22:00</span>
                        </div>
                        <div class="time-item d-flex justify-content-between mb-2">
                            <span class="text-light opacity-75 fs-5">Saturday</span>
                            <span class="text-warning fs-5">8:00 - 23:00</span>
                        </div>
                        <div class="time-item d-flex justify-content-between mb-2">
                            <span class="text-light opacity-75 fs-5">Sunday</span>
                            <span class="text-warning fs-5">8:00 - 21:00</span>
                        </div>
                    </div>
                </div>
            </div>
    
            <hr class="my-4 border-secondary">
    
            <!-- Copyright -->
            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-light opacity-75 mb-0 fs-5">
                        &copy; {{ date('Y') }} <span class="text-warning fw-bold">Qavi Coffee</span>. All rights reserved. | 
                        Created by <span class="text-warning">Palepi Jaya</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SWIPER -->
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

    <!-- Custom JS File Link -->
    <script src="{{ asset('js/script.js') }}"></script>
    
    <!-- Add to cart handled centrally in public/js/script.js -->
</body>
</html>