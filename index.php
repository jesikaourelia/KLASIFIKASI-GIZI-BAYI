<?php
require_once 'config/session.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isLoggedIn()) {
    if (getUserRole() == 'user') {
        header('Location: pages/user/dashboard.php');
    } else {
        header('Location: pages/dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Sistem Klasifikasi Status Gizi Bayi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #f093fb;
            --success: #4facfe;
            --dark: #2d3748;
            --light: #f7fafc;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', 'Segoe UI', sans-serif;
            overflow-x: hidden;
            color: #333;
        }
        
        /* Navigation */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            padding: 1rem 0;
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.12);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--primary) !important;
            transition: transform 0.3s ease;
        }
        
        .navbar-brand:hover {
            transform: scale(1.05);
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--dark) !important;
            margin: 0 0.5rem;
            position: relative;
            transition: color 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 200% 200%;
            animation: gradientShift 15s ease infinite;
            color: white;
            padding: 120px 0 100px;
            position: relative;
            overflow: hidden;
            min-height: 90vh;
            display: flex;
            align-items: center;
        }
        
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, white, transparent);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-icon {
            font-size: 5.5rem;
            margin-bottom: 1.5rem;
            animation: float 4s ease-in-out infinite;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.2));
        }
        
        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
            }
            50% { 
                transform: translateY(-25px) rotate(5deg); 
            }
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 400;
            line-height: 1.8;
            margin-bottom: 2.5rem;
            opacity: 0.95;
        }
        
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .btn-hero:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .btn-hero-primary {
            background: white;
            color: var(--primary);
        }
        
        .btn-hero-outline {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
            backdrop-filter: blur(10px);
        }
        
        .btn-hero-outline:hover {
            background: white;
            color: var(--primary);
        }
        
        /* Features Section */
        .features-section {
            padding: 100px 0;
            background: white;
        }
        
        .section-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: #718096;
            margin-bottom: 4rem;
        }
        
        .feature-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            background: white;
            overflow: hidden;
            position: relative;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
        }
        
        .feature-icon {
            font-size: 3.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .feature-card h4 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 1rem;
        }
        
        .feature-card p {
            color: #718096;
            line-height: 1.7;
        }
        
        /* About Section */
        .about-section {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            padding: 100px 0;
            position: relative;
        }
        
        .about-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="%23667eea" opacity="0.1"/></svg>');
            opacity: 0.3;
        }
        
        .tech-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .tech-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
        }
        
        .tech-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .cta-content {
            position: relative;
            z-index: 2;
        }
        
        .btn-cta {
            background: white;
            color: var(--primary);
            padding: 18px 50px;
            font-size: 1.2rem;
            font-weight: 700;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: none;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .btn-cta:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
        }
        
        /* Footer */
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 30px;
        }
        
        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: white;
        }
        
        .stat-card {
            text-align: center;
            padding: 2rem;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            color: #718096;
            font-weight: 500;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .hero-icon {
                font-size: 4rem;
            }
        }
        
        /* Scroll Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-heart-pulse-fill"></i> Sistem Klasifikasi Gizi Bayi
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a class="btn btn-primary btn-cta px-4" href="login.php">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section" id="beranda">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content fade-in">
                    <div class="text-center text-lg-start">
                        <i class="bi bi-heart-pulse-fill hero-icon"></i>
                        <h1 class="hero-title">Sistem Klasifikasi<br>Status Gizi Bayi</h1>
                        <p class="hero-subtitle">
                            Sistem Pendukung Keputusan berbasis <strong>K-Nearest Neighbors (K-NN)</strong> 
                            untuk membantu tenaga kesehatan dan orang tua dalam memantau pertumbuhan 
                            dan perkembangan anak dengan akurat dan efisien.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center justify-content-lg-start">
                            <a href="login.php" class="btn btn-hero btn-hero-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem
                            </a>
                            <a href="#tentang" class="btn btn-hero btn-hero-outline">
                                <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0 fade-in">
                    <div class="position-relative">
                        <div style="width: 100%; max-width: 500px; margin: 0 auto;">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(102,126,234,0.2), rgba(118,75,162,0.2)); border-radius: 50%; filter: blur(60px);"></div>
                            <div class="position-relative" style="font-size: 15rem; line-height: 1;">
                                👶
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">4</div>
                        <div class="stat-label">Indeks Klasifikasi</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Dataset Training</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">K-NN</div>
                        <div class="stat-label">Algoritma ML</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card fade-in">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Akses Online</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="fitur">
        <div class="container">
            <div class="text-center mb-5 fade-in">
                <h2 class="section-title">Fitur Utama</h2>
                <p class="section-subtitle">Sistem ini dilengkapi dengan berbagai fitur canggih untuk mendukung klasifikasi status gizi</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-calculator-fill feature-icon"></i>
                            <h4 class="card-title">Klasifikasi K-NN</h4>
                            <p class="card-text">
                                Menggunakan algoritma K-Nearest Neighbors untuk mengklasifikasikan status gizi 
                                bayi secara akurat berdasarkan data antropometri dengan tingkat akurasi tinggi.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-graph-up-arrow feature-icon"></i>
                            <h4 class="card-title">Laporan & Grafik</h4>
                            <p class="card-text">
                                Visualisasi data dengan grafik interaktif dan laporan lengkap untuk 
                                memantau perkembangan status gizi bayi secara real-time.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-lightbulb-fill feature-icon"></i>
                            <h4 class="card-title">Rekomendasi Cerdas</h4>
                            <p class="card-text">
                                Memberikan rekomendasi tindakan yang tepat berdasarkan hasil klasifikasi 
                                status gizi untuk perawatan optimal dan pencegahan dini.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-database-fill feature-icon"></i>
                            <h4 class="card-title">Manajemen Data</h4>
                            <p class="card-text">
                                Kelola data bayi dan dataset latih dengan mudah melalui antarmuka yang 
                                user-friendly dan intuitif dengan sistem backup otomatis.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-bar-chart-fill feature-icon"></i>
                            <h4 class="card-title">Evaluasi Model</h4>
                            <p class="card-text">
                                Confusion Matrix dan metrik evaluasi untuk mengukur akurasi dan 
                                performa algoritma klasifikasi dengan analisis mendalam.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card feature-card p-4 h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="bi bi-shield-check feature-icon"></i>
                            <h4 class="card-title">Akses Terkontrol</h4>
                            <p class="card-text">
                                Sistem keamanan dengan role-based access control untuk admin, 
                                petugas kesehatan, dan user umum dengan enkripsi data.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section" id="tentang">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 fade-in">
                    <h2 class="section-title">Tentang Sistem</h2>
                    <p class="lead mb-4" style="color: #4a5568; line-height: 1.8;">
                        Sistem ini dirancang untuk membantu tenaga kesehatan dan orang tua dalam 
                        memantau pertumbuhan dan perkembangan anak berdasarkan data antropometri 
                        (berat badan, tinggi badan, usia, jenis kelamin).
                    </p>
                    <p class="mb-4" style="color: #4a5568; line-height: 1.8;">
                        Menggunakan algoritma <strong>K-Nearest Neighbors (K-NN)</strong>, sistem ini 
                        dapat mengklasifikasikan status gizi bayi menjadi 4 kategori dengan akurasi tinggi:
                    </p>
                    <ul class="list-unstyled" style="line-height: 2.5;">
                        <li class="mb-3">
                            <i class="bi bi-check-circle-fill text-success me-2 fs-5"></i> 
                            <strong>Gizi Baik</strong> - Status gizi optimal untuk pertumbuhan
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-2 fs-5"></i> 
                            <strong>Gizi Kurang</strong> - Perlu peningkatan asupan gizi
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-x-circle-fill text-danger me-2 fs-5"></i> 
                            <strong>Stunting</strong> - Perlu intervensi khusus dan monitoring
                        </li>
                        <li class="mb-3">
                            <i class="bi bi-info-circle-fill text-info me-2 fs-5"></i> 
                            <strong>Obesitas</strong> - Perlu pengaturan pola makan dan aktivitas
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 fade-in">
                    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                        <div class="card-body p-5">
                            <h5 class="card-title mb-4" style="font-weight: 700;">
                                <i class="bi bi-info-circle-fill text-primary"></i> Informasi Teknis
                            </h5>
                            <div class="row g-4">
                                <div class="col-6">
                                    <div class="tech-card">
                                        <i class="bi bi-code-slash tech-icon text-primary"></i>
                                        <p class="mb-0 fw-bold">PHP 8.0+</p>
                                        <small class="text-muted">Backend</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="tech-card">
                                        <i class="bi bi-database tech-icon text-success"></i>
                                        <p class="mb-0 fw-bold">MySQL 8</p>
                                        <small class="text-muted">Database</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="tech-card">
                                        <i class="bi bi-bootstrap tech-icon text-info"></i>
                                        <p class="mb-0 fw-bold">Bootstrap 5</p>
                                        <small class="text-muted">Framework</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="tech-card">
                                        <i class="bi bi-graph-up tech-icon text-warning"></i>
                                        <p class="mb-0 fw-bold">Chart.js</p>
                                        <small class="text-muted">Visualization</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center cta-content fade-in">
            <h2 class="display-4 fw-bold mb-4" style="text-shadow: 0 2px 10px rgba(0,0,0,0.2);">Siap Memulai?</h2>
            <p class="lead mb-5" style="font-size: 1.3rem; opacity: 0.95;">
                Masuk ke sistem untuk mulai menggunakan fitur klasifikasi status gizi bayi<br>
                dan dapatkan rekomendasi yang tepat untuk kesehatan anak Anda
            </p>
            <a href="login.php" class="btn btn-cta">
                <i class="bi bi-box-arrow-in-right"></i> Masuk ke Sistem Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <div class="mb-4">
                <i class="bi bi-heart-pulse-fill fs-1 text-primary"></i>
            </div>
            <p class="mb-2 fs-5">
                Sistem Klasifikasi Status Gizi Bayi
            </p>
            <p class="mb-0 text-muted">
                Metode K-Nearest Neighbors (K-NN)
            </p>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <p class="mb-0">
                &copy; <?php echo date('Y'); ?> All Rights Reserved
            </p>
            <p class="mb-0 mt-2">
                <small>Dibuat dengan ❤️ untuk mendukung kesehatan anak Indonesia</small>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scroll untuk anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Fade in animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });

        // Add stagger delay to feature cards
        document.querySelectorAll('.feature-card').forEach((card, index) => {
            card.style.transitionDelay = `${index * 0.1}s`;
        });
    </script>
</body>
</html>
