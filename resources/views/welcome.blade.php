<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Fashion</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,.08);
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1441986300917-64674bd600d8');
            background-size: cover;
            background-position: center;
            min-height: 500px;
            color: white;
        }
        .product-card {
            border: none;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .product-img {
            height: 250px;
            object-fit: cover;
        }
        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .category-img {
            transition: transform 0.3s ease;
        }
        .category-card:hover .category-img {
            transform: scale(1.1);
        }
        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .btn-shop {
            background: #333;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
        }
        .btn-shop:hover {
            background: #222;
            color: white;
        }

        <!-- Styles -->
        <style>
            .card {
                background: rgba(255, 255, 255, 0.9);
                border-radius: 20px;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
                padding: 2rem;
                text-align: center;
                transition: transform 0.3s ease;
            }
            .card:hover {
                transform: translateY(-5px);
            }
            .feature-icon {
                width: 60px;
                height: 60px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1rem;
            }
            .feature-icon i {
                color: white;
                font-size: 24px;
            }
            .btn-custom {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border: none;
                color: white;
                padding: 10px 25px;
                border-radius: 25px;
                transition: all 0.3s ease;
            }
            .btn-custom:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                color: white;
            }.relative{position:relative}.mx-auto{margin-left:auto;margin-right:auto}.mx-6{margin-left:1.5rem;margin-right:1.5rem}.ml-4{margin-left:1rem}.mt-16{margin-top:4rem}.mt-6{margin-top:1.5rem}.mt-4{margin-top:1rem}.-mt-px{margin-top:-1px}.mr-1{margin-right:0.25rem}.flex{display:flex}.inline-flex{display:inline-flex}.grid{display:grid}.h-16{height:4rem}.h-7{height:1.75rem}.h-6{height:1.5rem}.h-5{height:1.25rem}.min-h-screen{min-height:100vh}.w-auto{width:auto}.w-16{width:4rem}.w-7{width:1.75rem}.w-6{width:1.5rem}.w-5{width:1.25rem}.max-w-7xl{max-width:80rem}.shrink-0{flex-shrink:0}.scale-100{--tw-scale-x:1;--tw-scale-y:1;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}.grid-cols-1{grid-template-columns:repeat(1, minmax(0, 1fr))}.items-center{align-items:center}.justify-center{justify-content:center}.gap-6{gap:1.5rem}.gap-4{gap:1rem}.self-center{align-self:center}.rounded-lg{border-radius:0.5rem}.rounded-full{border-radius:9999px}.bg-gray-100{--tw-bg-opacity:1;background-color:rgb(243 244 246 / var(--tw-bg-opacity))}.bg-white{--tw-bg-opacity:1;background-color:rgb(255 255 255 / var(--tw-bg-opacity))}.bg-red-50{--tw-bg-opacity:1;background-color:rgb(254 242 242 / var(--tw-bg-opacity))}.bg-dots-darker{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E")}.from-gray-700\/50{--tw-gradient-from:rgb(55 65 81 / 0.5);--tw-gradient-to:rgb(55 65 81 / 0);--tw-gradient-stops:var(--tw-gradient-from), var(--tw-gradient-to)}.via-transparent{--tw-gradient-to:rgb(0 0 0 / 0);--tw-gradient-stops:var(--tw-gradient-from), transparent, var(--tw-gradient-to)}.bg-center{background-position:center}.stroke-red-500{stroke:#ef4444}.stroke-gray-400{stroke:#9ca3af}.p-6{padding:1.5rem}.px-6{padding-left:1.5rem;padding-right:1.5rem}.text-center{text-align:center}.text-right{text-align:right}.text-xl{font-size:1.25rem;line-height:1.75rem}.text-sm{font-size:0.875rem;line-height:1.25rem}.font-semibold{font-weight:600}.leading-relaxed{line-height:1.625}.text-gray-600{--tw-text-opacity:1;color:rgb(75 85 99 / var(--tw-text-opacity))}.text-gray-900{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity))}.text-gray-500{--tw-text-opacity:1;color:rgb(107 114 128 / var(--tw-text-opacity))}.underline{-webkit-text-decoration-line:underline;text-decoration-line:underline}.antialiased{-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}.shadow-2xl{--tw-shadow:0 25px 50px -12px rgb(0 0 0 / 0.25);--tw-shadow-colored:0 25px 50px -12px var(--tw-shadow-color);box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.shadow-gray-500\/20{--tw-shadow-color:rgb(107 114 128 / 0.2);--tw-shadow:var(--tw-shadow-colored)}.transition-all{transition-property:all;transition-timing-function:cubic-bezier(0.4, 0, 0.2, 1);transition-duration:150ms}.selection\:bg-red-500 *::selection{--tw-bg-opacity:1;background-color:rgb(239 68 68 / var(--tw-bg-opacity))}.selection\:text-white *::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.selection\:bg-red-500::selection{--tw-bg-opacity:1;background-color:rgb(239 68 68 / var(--tw-bg-opacity))}.selection\:text-white::selection{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.hover\:text-gray-900:hover{--tw-text-opacity:1;color:rgb(17 24 39 / var(--tw-text-opacity))}.hover\:text-gray-700:hover{--tw-text-opacity:1;color:rgb(55 65 81 / var(--tw-text-opacity))}.focus\:rounded-sm:focus{border-radius:0.125rem}.focus\:outline:focus{outline-style:solid}.focus\:outline-2:focus{outline-width:2px}.focus\:outline-red-500:focus{outline-color:#ef4444}.group:hover .group-hover\:stroke-gray-600{stroke:#4b5563}@media (prefers-reduced-motion: no-preference){.motion-safe\:hover\:scale-\[1\.01\]:hover{--tw-scale-x:1.01;--tw-scale-y:1.01;transform:translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))}}@media (prefers-color-scheme: dark){.dark\:bg-gray-900{--tw-bg-opacity:1;background-color:rgb(17 24 39 / var(--tw-bg-opacity))}.dark\:bg-gray-800\/50{background-color:rgb(31 41 55 / 0.5)}.dark\:bg-red-800\/20{background-color:rgb(153 27 27 / 0.2)}.dark\:bg-dots-lighter{background-image:url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")}.dark\:bg-gradient-to-bl{background-image:linear-gradient(to bottom left, var(--tw-gradient-stops))}.dark\:stroke-gray-600{stroke:#4b5563}.dark\:text-gray-400{--tw-text-opacity:1;color:rgb(156 163 175 / var(--tw-text-opacity))}.dark\:text-white{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.dark\:shadow-none{--tw-shadow:0 0 #0000;--tw-shadow-colored:0 0 #0000;box-shadow:var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)}.dark\:ring-1{--tw-ring-offset-shadow:var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);--tw-ring-shadow:var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);box-shadow:var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)}.dark\:ring-inset{--tw-ring-inset:inset}.dark\:ring-white\/5{--tw-ring-color:rgb(255 255 255 / 0.05)}.dark\:hover\:text-white:hover{--tw-text-opacity:1;color:rgb(255 255 255 / var(--tw-text-opacity))}.group:hover .dark\:group-hover\:stroke-gray-400{stroke:#9ca3af}}@media (min-width: 640px){.sm\:fixed{position:fixed}.sm\:top-0{top:0px}.sm\:right-0{right:0px}.sm\:ml-0{margin-left:0px}.sm\:flex{display:flex}.sm\:items-center{align-items:center}.sm\:justify-center{justify-content:center}.sm\:justify-between{justify-content:space-between}.sm\:text-left{text-align:left}.sm\:text-right{text-align:right}}@media (min-width: 768px){.md\:grid-cols-2{grid-template-columns:repeat(2, minmax(0, 1fr))}}@media (min-width: 1024px){.lg\:gap-8{gap:2rem}.lg\:p-8{padding:2rem}}
        </style>
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light sticky-top">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-tshirt me-2"></i>
                    Toko Fashion
                    <p>{{ $deskripsi ?? '' }}</p>   
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#new-arrivals">Koleksi Baru</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#categories">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#trending">Tren</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#sale">Diskon</a>
                        </li>
                    </ul>
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fas fa-search"></i></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="fas fa-shopping-cart"></i></a>
                        </li>
                        @if (Route::has('login'))
                            @auth
                                <li class="nav-item">
                                    <a href="{{ url('/home') }}" class="nav-link">
                                        <i class="fas fa-user"></i> Akun
                                    </a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                                </li>
                                @if (Route::has('register'))
                                    <li class="nav-item">
                                        <a href="{{ route('register') }}" class="nav-link">Daftar</a>
                                    </li>
                                @endif
                            @endauth
                        @endif
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="hero-section d-flex align-items-center text-center mb-5">
            <div class="container">
                <h1 class="display-4 mb-4">Koleksi Musim Baru</h1>
                <p class="lead mb-5">Temukan tren fashion terbaru</p>
                <a href="#new-arrivals" class="btn btn-shop">Belanja Sekarang</a>
            </div>
        </section>

        <!-- Main Content -->
        <div class="container">
            <!-- Categories -->
            <section id="categories" class="mb-5">
                <h2 class="text-center mb-4">Belanja Berdasarkan Kategori</h2>
                <div class="row">
                    <div class="col-md-4">
                        <div class="category-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="w-100 category-img" alt="Men's Fashion">
                            <div class="category-overlay">
                                <h3>Fashion Pria</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="category-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="w-100 category-img" alt="Women's Fashion">
                            <div class="category-overlay">
                                <h3>Fashion Wanita</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="category-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="w-100 category-img" alt="Accessories">
                            <div class="category-overlay">
                                <h3>Aksesoris</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- New Arrivals -->
            <section id="new-arrivals" class="mb-5">
                <h2 class="text-center mb-4">Koleksi Baru</h2>
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="card-img-top product-img" alt="Product">
                            <div class="card-body">
                                <h5 class="card-title">Kaos Santai</h5>
                                <p class="card-text text-muted">$29.99</p>
                                <a href="#" class="btn btn-shop btn-sm">Tambah ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="card-img-top product-img" alt="Product">
                            <div class="card-body">
                                <h5 class="card-title">Gaun Musim Panas</h5>
                                <p class="card-text text-muted">$49.99</p>
                                <a href="#" class="btn btn-shop btn-sm">Tambah ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="card-img-top product-img" alt="Product">
                            <div class="card-body">
                                <h5 class="card-title">Jaket Denim</h5>
                                <p class="card-text text-muted">$79.99</p>
                                <a href="#" class="btn btn-shop btn-sm">Tambah ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card product-card">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3" class="card-img-top product-img" alt="Product">
                            <div class="card-body">
                                <h5 class="card-title">Sepatu Klasik</h5>
                                <p class="card-text text-muted">$89.99</p>
                                <a href="#" class="btn btn-shop btn-sm">Tambah ke Keranjang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features -->
            <section class="mb-5">
                <div class="row text-center">
                    <div class="col-md-4">
                        <i class="fas fa-truck fa-2x mb-3"></i>
                        <h4>Gratis Ongkir</h4>
                        <p class="text-muted">Untuk pesanan di atas $50</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-undo fa-2x mb-3"></i>
                        <h4>Pengembalian Mudah</h4>
                        <p class="text-muted">Kebijakan retur 30 hari</p>
                    </div>
                    <div class="col-md-4">
                        <i class="fas fa-lock fa-2x mb-3"></i>
                        <h4>Pembayaran Aman</h4>
                        <p class="text-muted">Pembayaran 100% aman</p>
                    </div>
                </div>
            </section>

            <!-- Newsletter -->
            <section class="text-center mb-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <h3>Berlangganan Newsletter Kami</h3>
                        <p class="text-muted">Dapatkan info produk baru dan promo spesial</p>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Masukkan email Anda">
                            <button class="btn btn-shop" type="button">Berlangganan</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Footer -->
        <footer class="bg-dark text-white pt-5 pb-3">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 mb-4">
                        <h5>Toko Fashion</h5>
                        <p class="text-muted">Satu tempat untuk fashion dan aksesoris terkini.</p>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h5>Tautan Cepat</h5>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-muted">Tentang Kami</a></li>
                            <li><a href="#" class="text-muted">Kontak</a></li>
                            <li><a href="#" class="text-muted">FAQ</a></li>
                            <li><a href="#" class="text-muted">Info Pengiriman</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h5>Kategori</h5>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-muted">Fashion Pria</a></li>
                            <li><a href="#" class="text-muted">Fashion Wanita</a></li>
                            <li><a href="#" class="text-muted">Aksesoris</a></li>
                            <li><a href="#" class="text-muted">Diskon</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 mb-4">
                        <h5>Ikuti Kami</h5>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-muted"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-muted"><i class="fab fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>
                <hr class="mt-4 mb-3">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="small text-muted mb-0">&copy; 2025 Toko Fashion. Semua hak dilindungi.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="small text-muted mb-0">
                            <a href="#" class="text-muted">Syarat Layanan</a> | 
                            <a href="#" class="text-muted">Kebijakan Privasi</a>
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        </div>
    </body>
</html>
