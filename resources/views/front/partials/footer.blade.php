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
                    <li class="mb-2"><a href="{{ route('front.index') }}#home" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Home</a></li>
                    <li class="mb-2"><a href="{{ route('front.index') }}#about" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">About</a></li>
                    <li class="mb-2"><a href="{{ route('front.index') }}#menu" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Menu</a></li>
                    <li class="mb-2"><a href="{{ route('front.index') }}#review" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Reviews</a></li>
                    <li class="mb-2"><a href="{{ route('front.index') }}#book" class="text-light text-decoration-none opacity-75 hover-text-warning fs-5">Booking</a></li>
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