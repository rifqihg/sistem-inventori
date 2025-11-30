<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gudang Produk - Enterprise Inventory Management</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6d28d9;
            --primary-light: #8b5cf6;
            --primary-pale: #ede9fe;
            --secondary: #059669;
            --secondary-light: #10b981;
            --secondary-pale: #d1fae5;
            --accent: #d97706;
            --accent-light: #f59e0b;
            --accent-pale: #fef3c7;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
            --text-light: #64748b;
            --text-muted: #94a3b8;
            --border: #e2e8f0;
            --border-light: #f1f5f9;
            --shadow: rgba(0, 0, 0, 0.05);
            --shadow-light: rgba(0, 0, 0, 0.02);
            --glass: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(255, 255, 255, 0.8);
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
        }
        
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: var(--background);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* ===== NAVBAR REDESIGN ===== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            background: var(--surface);
            box-shadow: 0 2px 10px var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-logo {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
            margin: 0 auto;
        }

        .nav-link {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .nav-link:hover {
            color: var(--primary);
            background: var(--primary-pale);
        }

        .nav-link.active {
            color: var(--primary);
            background: var(--primary-pale);
        }

        .auth-header {
            display: flex;
            gap: 1rem;
        }

        .hamburger-menu {
            display: none;
            flex-direction: column;
            cursor: pointer;
            gap: 4px;
        }

        .hamburger-menu span {
            width: 25px;
            height: 3px;
            background: var(--text);
            transition: all 0.3s ease;
        }

        .mobile-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: var(--surface);
            box-shadow: 0 5px 15px var(--shadow);
            flex-direction: column;
            padding: 1rem 0;
            z-index: 999;
        }

        .mobile-menu.active {
            display: flex;
        }

        .mobile-nav-link {
            display: block;
            padding: 1rem 2rem;
            text-decoration: none;
            color: var(--text);
            border-bottom: 1px solid var(--border-light);
        }

        .mobile-nav-link:hover {
            background: var(--primary-pale);
            color: var(--primary);
        }

        .mobile-auth {
            padding: 1rem 2rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            border-top: 1px solid var(--border-light);
        }

        /* Pages */
        .page {
            display: none;
            min-height: 80vh;
            padding: 4rem 5%;
        }

        .page.active {
            display: block;
        }

        /* Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 4rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hero-content {
            flex: 1;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-illustration {
            width: 100%;
            max-width: 500px;
            height: auto;
            border-radius: 1rem;
            background: linear-gradient(135deg, var(--primary-pale) 0%, var(--secondary-pale) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            box-shadow: 0 10px 30px var(--shadow);
        }

        .logo {
            font-size: 3.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
            position: relative;
            display: inline-block;
        }

        .logo::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), transparent);
            border-radius: 2px;
        }

        .tagline {
            color: var(--text-light);
            font-size: 1.3rem;
            margin-bottom: 1rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .description {
            color: var(--text);
            margin-bottom: 3rem;
            line-height: 1.7;
            font-size: 1.2rem;
            max-width: 600px;
            opacity: 0.8;
        }

        /* Stats */
        .stats {
            display: flex;
            gap: 2rem;
            margin: 2.5rem 0;
            flex-wrap: wrap;
        }

        .stat-item {
            text-align: left;
            padding: 1rem 0;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
            line-height: 1;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        /* Buttons */
        .btn {
            padding: 1rem 2.5rem;
            border-radius: 1rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px var(--shadow);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(109, 40, 217, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
        }

        .btn-outline {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
            backdrop-filter: blur(10px);
        }

        .btn-outline:hover {
            background: var(--border-light);
            border-color: var(--text-light);
            transform: translateY(-3px);
        }

        /* Auth Buttons */
        .btn-auth {
            padding: 0.8rem 1.5rem;
            font-size: 0.9rem;
            border-radius: 0.8rem;
        }

        .btn-login {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .btn-login:hover {
            background: var(--border-light);
            border-color: var(--text-light);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
            color: white;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--secondary-light), #047857);
        }

        .btn-dashboard {
            background: linear-gradient(135deg, var(--accent), var(--accent-light));
            color: white;
        }

        .btn-dashboard:hover {
            background: linear-gradient(135deg, var(--accent-light), #b45309);
        }

        /* CTA Section */
        .cta-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin: 2.5rem 0;
        }

        /* Features Page */
        .features-header {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 4rem;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--text);
        }

        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--surface);
            padding: 2.5rem 2rem;
            border-radius: 1.2rem;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 5px 15px var(--shadow-light);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px var(--shadow);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text);
        }

        .feature-desc {
            color: var(--text-light);
            line-height: 1.6;
            font-size: 1rem;
        }

        /* Contact Page */
        .contact-container {
            display: flex;
            gap: 4rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-info {
            flex: 1;
        }

        .contact-form {
            flex: 1;
            background: var(--surface);
            padding: 2.5rem;
            border-radius: 1.2rem;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--border);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .contact-icon {
            font-size: 1.5rem;
            color: var(--primary);
            background: var(--primary-pale);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .contact-details h3 {
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .contact-details p {
            color: var(--text-light);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        .footer {
            padding: 3rem 5%;
            border-top: 1px solid var(--border);
            color: var(--text-light);
            background: var(--surface);
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-links {
            display: flex;
            gap: 1.5rem;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
            font-size: 0.9rem;
        }

        .footer-links a:hover {
            color: var(--text);
        }

        .copyright {
            font-size: 0.9rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }
            
            .logo::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .contact-container {
                flex-direction: column;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 1rem 5%;
            }
            
            .nav-menu {
                display: none;
            }
            
            .auth-header {
                display: none;
            }
            
            .hamburger-menu {
                display: flex;
            }
            
            .page {
                padding: 3rem 5%;
            }
            
            .logo {
                font-size: 2.5rem;
            }
            
            .tagline {
                font-size: 1.2rem;
            }
            
            .description {
                font-size: 1.1rem;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 280px;
            }
            
            .features {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            
            .stats {
                gap: 1rem;
                justify-content: center;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .footer-content {
                flex-direction: column;
                text-align: center;
            }
            
            .footer-links {
                justify-content: center;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .page {
                padding: 2rem 5%;
            }
            
            .logo {
                font-size: 2rem;
            }
            
            .feature-card {
                padding: 1.5rem 1rem;
            }
            
            .stats {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .contact-form {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-logo">Gudang Produk</div>
        <ul class="nav-menu">
            <li><a href="#" class="nav-link active" data-page="home">Beranda</a></li>
            <li><a href="#" class="nav-link" data-page="features">Fitur</a></li>
            <li><a href="#" class="nav-link" data-page="contact">Kontak</a></li>
        </ul>
        <div class="auth-header">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-auth btn-dashboard">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-auth btn-login">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-auth btn-login">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-auth btn-register">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    @endif
                @endauth
            @endif
        </div>
        <div class="hamburger-menu">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu">
        <a href="#" class="mobile-nav-link active" data-page="home">Beranda</a>
        <a href="#" class="mobile-nav-link" data-page="features">Fitur</a>
        <a href="#" class="mobile-nav-link" data-page="contact">Kontak</a>
        <div class="mobile-auth">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-auth btn-dashboard" style="width: 100%; text-align: center;">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline; width: 100%;">
                        @csrf
                        <button type="submit" class="btn btn-auth btn-login" style="width: 100%;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-auth btn-login" style="width: 100%; text-align: center;">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-auth btn-register" style="width: 100%; text-align: center;">
                            <i class="fas fa-user-plus"></i> Daftar
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>

    <!-- Home Page -->
    <section id="home" class="page active">
        <div class="hero">
            <div class="hero-content">
                <div class="logo animate-fade-in" style="animation-delay: 0.1s;">Gudang Produk</div>
                <div class="tagline animate-fade-in" style="animation-delay: 0.2s;">Enterprise Inventory Management System</div>
                <p class="description animate-fade-in" style="animation-delay: 0.3s;">
                    Streamline your inventory management with our powerful, intuitive system. 
                    Track products, manage stock levels, and generate insightful reports - all in one place.
                </p>
                
                <!-- Stats -->
                <div class="stats animate-fade-in" style="animation-delay: 0.4s;">
                    <div class="stat-item">
                        <span class="stat-number">10K+</span>
                        <div class="stat-label">Products Managed</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <div class="stat-label">Businesses Trust Us</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <div class="stat-label">Uptime</div>
                    </div>
                </div>
                
                <!-- CTA Buttons -->
                @guest
                <div class="cta-buttons animate-fade-in" style="animation-delay: 0.5s;">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> Get Started Free
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                </div>
                @endguest
            </div>
            <div class="hero-image">
                <div class="hero-illustration animate-fade-in" style="animation-delay: 0.6s;">
                    <div class="illustration-content">
                        <div class="illustration-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Advanced Analytics Dashboard</h3>
                        <p>Gain insights into your inventory with our powerful analytics tools</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Page -->
    <section id="features" class="page">
        <div class="features-header animate-fade-in" style="animation-delay: 0.1s;">
            <h2 class="section-title">Powerful Features</h2>
            <p class="section-subtitle">
                Everything you need to manage your inventory efficiently and make data-driven decisions
            </p>
        </div>
        
        <div class="features">
            <div class="feature-card animate-fade-in" style="animation-delay: 0.2s;">
                <div class="feature-icon"><i class="fas fa-boxes"></i></div>
                <h3 class="feature-title">Stock Management</h3>
                <p class="feature-desc">Track inventory levels, set reorder points, and manage stock across multiple locations with real-time updates and alerts.</p>
            </div>
            <div class="feature-card animate-fade-in" style="animation-delay: 0.3s;">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3 class="feature-title">Analytics & Reports</h3>
                <p class="feature-desc">Gain insights with detailed reports on sales, stock movement, and profitability. Make informed decisions with our advanced analytics dashboard.</p>
            </div>
            <div class="feature-card animate-fade-in" style="animation-delay: 0.4s;">
                <div class="feature-icon"><i class="fas fa-barcode"></i></div>
                <h3 class="feature-title">Barcode Integration</h3>
                <p class="feature-desc">Easily scan and track items with barcode support for efficient inventory management and reduced manual entry errors.</p>
            </div>
            <div class="feature-card animate-fade-in" style="animation-delay: 0.5s;">
                <div class="feature-icon"><i class="fas fa-users-cog"></i></div>
                <h3 class="feature-title">Multi-User Access</h3>
                <p class="feature-desc">Collaborate with your team with role-based permissions and access controls. Ensure data security while enabling teamwork.</p>
            </div>
            <div class="feature-card animate-fade-in" style="animation-delay: 0.6s;">
                <div class="feature-icon"><i class="fas fa-sync-alt"></i></div>
                <h3 class="feature-title">Real-Time Sync</h3>
                <p class="feature-desc">Keep all your data synchronized across devices and locations in real-time. Never worry about outdated information again.</p>
            </div>
            <div class="feature-card animate-fade-in" style="animation-delay: 0.7s;">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3 class="feature-title">Data Security</h3>
                <p class="feature-desc">Your data is protected with enterprise-grade security measures, including encryption and regular backups.</p>
            </div>
        </div>
    </section>

    <!-- Contact Page -->
    <section id="contact" class="page">
        <div class="contact-container">
            <div class="contact-info">
                <h2 class="section-title animate-fade-in" style="animation-delay: 0.1s;">Get In Touch</h2>
                <p class="section-subtitle animate-fade-in" style="animation-delay: 0.2s;">
                    Have questions or need assistance? Our team is here to help you get the most out of Gudang Produk.
                </p>
                
                <div class="contact-items">
                    <div class="contact-item animate-fade-in" style="animation-delay: 0.3s;">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Our Office</h3>
                            <p>123 Business District<br>Jakarta Selatan, 12950<br>Indonesia</p>
                        </div>
                    </div>
                    
                    <div class="contact-item animate-fade-in" style="animation-delay: 0.4s;">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Phone Number</h3>
                            <p>+62 21 1234 5678<br>+62 812 3456 7890</p>
                        </div>
                    </div>
                    
                    <div class="contact-item animate-fade-in" style="animation-delay: 0.5s;">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email Address</h3>
                            <p>info@gudangproduk.co.id<br>support@gudangproduk.co.id</p>
                        </div>
                    </div>
                    
                    <div class="contact-item animate-fade-in" style="animation-delay: 0.6s;">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Business Hours</h3>
                            <p>Monday - Friday: 9:00 - 18:00<br>Saturday: 9:00 - 14:00</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form animate-fade-in" style="animation-delay: 0.7s;">
                <h3>Send Us a Message</h3>
                <form>
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <input type="text" id="name" class="form-control" placeholder="Enter your full name">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your email address">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="subject">Subject</label>
                        <input type="text" id="subject" class="form-control" placeholder="Enter the subject">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="message">Message</label>
                        <textarea id="message" class="form-control" placeholder="Enter your message"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="copyright">
                &copy; 2024 Gudang Produk. Seluruh hak cipta dilindungi undang-undang.
            </div>
            <div class="footer-links">
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat dan Ketentuan</a>
                <a href="#">Bantuan</a>
                <a href="#">Kontak Kami</a>
            </div>
        </div>
    </footer>

    <script>
        // Page navigation
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
            const pages = document.querySelectorAll('.page');
            const hamburgerMenu = document.querySelector('.hamburger-menu');
            const mobileMenu = document.querySelector('.mobile-menu');
            
            // Toggle mobile menu
            hamburgerMenu.addEventListener('click', function() {
                mobileMenu.classList.toggle('active');
                this.classList.toggle('active');
            });
            
            // Handle page navigation
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links and pages
                    navLinks.forEach(navLink => navLink.classList.remove('active'));
                    pages.forEach(page => page.classList.remove('active'));
                    
                    // Add active class to clicked link and corresponding page
                    this.classList.add('active');
                    const pageId = this.getAttribute('data-page');
                    document.getElementById(pageId).classList.add('active');
                    
                    // Close mobile menu after clicking a link
                    if (mobileMenu.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        hamburgerMenu.classList.remove('active');
                    }
                });
            });
            
            // Close mobile menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.navbar') && !e.target.closest('.mobile-menu')) {
                    mobileMenu.classList.remove('active');
                    hamburgerMenu.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>