@extends('layout.app')

@section('title', 'Dashboard - Gudang Produk')
@section('page-title', 'Dashboard')
@section('title-icon', 'fa-tachometer-alt')

@section('content')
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
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
    }

    .dashboard-content {
        animation: fadeInUp 0.6s ease-out;
        background: var(--background);
        min-height: 100vh;
        padding: 1.5rem;
    }

    /* Header Section dengan Gradient Baru */
    .dashboard-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .welcome-section {
        flex: 1;
        min-width: 300px;
    }

    .welcome-title {
        font-size: 1.75rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }

    .welcome-subtitle {
        color: var(--text-light);
        font-size: 1rem;
    }

    .date-badge {
        background: var(--surface);
        border: 1px solid var(--border);
        padding: 0.75rem 1.5rem;
        border-radius: 1rem;
        box-shadow: 0 2px 8px var(--shadow);
        text-align: center;
    }

    .date-day {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--primary);
    }

    .date-full {
        font-size: 0.875rem;
        color: var(--text-light);
    }

    /* Stats Grid - White Theme dengan Desain Baru */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-card {
        background: var(--surface);
        padding: 2rem;
        border-radius: 1.5rem;
        border: 1px solid var(--border);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 16px var(--shadow);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-light);
    }

    .stat-header {
        display: flex;
        justify-content: between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .stat-icon-container {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .stat-icon {
        font-size: 1.5rem;
        color: white;
    }

    .stat-trend {
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 1rem;
        background: var(--success);
        color: white;
    }

    .stat-trend.trend-up {
        background: var(--success);
    }

    .stat-trend.trend-down {
        background: var(--danger);
    }

    .stat-trend.trend-warning {
        background: var(--warning);
    }

    .stat-value {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: var(--text-light);
        font-size: 1rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .stat-description {
        color: var(--text-muted);
        font-size: 0.875rem;
    }

    /* Main Content Area - New Layout */
    .main-content-area {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .left-column {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .right-column {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* Content Cards - White Theme */
    .content-card {
        background: var(--surface);
        border-radius: 1.5rem;
        padding: 2rem;
        border: 1px solid var(--border);
        box-shadow: 0 4px 16px var(--shadow);
        transition: all 0.3s ease;
    }

    .content-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .section-title {
        font-size: 1.375rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-light);
    }

    .section-title i {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 1.25rem;
    }

    /* Quick Actions - New Design */
    .quick-actions-container {
        min-height: 200px;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .action-btn {
        padding: 1.5rem;
        background: var(--surface);
        border: 2px solid var(--border);
        border-radius: 1rem;
        color: var(--text);
        text-decoration: none;
        text-align: center;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        height: 100%;
        min-height: 120px;
    }

    .action-btn:hover {
        background: linear-gradient(135deg, var(--primary-pale), var(--accent-pale));
        border-color: var(--primary-light);
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(109, 40, 217, 0.15);
    }

    .action-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        font-size: 1.25rem;
        color: white;
    }

    .action-text {
        font-size: 0.95rem;
        font-weight: 600;
        text-align: center;
        line-height: 1.3;
    }

    /* Recent Products - New Design */
    .recent-products-container {
        flex: 1;
    }

    .table-container {
        background: var(--surface);
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid var(--border);
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
        min-width: 600px;
    }

    .table th {
        background: var(--background);
        padding: 1.25rem 1.5rem;
        text-align: left;
        color: var(--text-light);
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border);
    }

    .table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-light);
        color: var(--text);
        vertical-align: middle;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: var(--primary-pale);
    }

    /* Status Badges - New Design */
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.8rem;
        font-weight: 600;
        display: inline-block;
        border: 1px solid;
        white-space: nowrap;
    }

    .status-in-stock {
        background: var(--secondary-pale);
        color: var(--secondary);
        border-color: var(--secondary-light);
    }

    .status-low-stock {
        background: var(--accent-pale);
        color: var(--accent);
        border-color: var(--accent-light);
    }

    .status-out-of-stock {
        background: #fef2f2;
        color: var(--danger);
        border-color: #fecaca;
    }

    /* Stock Progress Bar */
    .stock-progress {
        margin-top: 0.5rem;
    }

    .progress-bar {
        width: 100%;
        height: 6px;
        background: var(--border-light);
        border-radius: 3px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .progress-high {
        background: var(--success);
    }

    .progress-medium {
        background: var(--warning);
    }

    .progress-low {
        background: var(--danger);
    }

    /* Summary Cards - New Design */
    .summary-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .summary-stat {
        background: var(--background);
        padding: 1.5rem;
        border-radius: 1rem;
        border: 1px solid var(--border);
        text-align: center;
        transition: all 0.3s ease;
    }

    .summary-stat:hover {
        background: var(--surface);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px var(--shadow);
    }

    .summary-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .summary-label {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.3;
    }

    /* Alert Cards - New Design */
    .alert-card {
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1rem;
        border: 1px solid;
        transition: all 0.3s ease;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }

    .alert-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px var(--shadow);
    }

    .alert-danger {
        background: #fef2f2;
        border-color: #fecaca;
    }

    .alert-warning {
        background: var(--accent-pale);
        border-color: var(--accent-light);
    }

    .alert-success {
        background: var(--secondary-pale);
        border-color: var(--secondary-light);
    }

    .alert-icon {
        font-size: 1.5rem;
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .alert-danger .alert-icon {
        color: var(--danger);
    }

    .alert-warning .alert-icon {
        color: var(--warning);
    }

    .alert-success .alert-icon {
        color: var(--success);
    }

    .alert-content {
        flex: 1;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 1rem;
        color: var(--text);
    }

    .alert-content p {
        margin: 0;
        font-size: 0.875rem;
        color: var(--text-light);
        line-height: 1.4;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: var(--text-light);
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 1rem;
        padding: 0.75rem 1.5rem;
        border: 1px solid var(--primary);
        border-radius: 0.75rem;
        transition: all 0.3s ease;
    }

    .empty-state a:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    /* Activity Timeline - New Feature */
    .activity-timeline {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .timeline-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        border-radius: 1rem;
        background: var(--surface);
        border: 1px solid var(--border);
        transition: all 0.3s ease;
    }

    .timeline-item:hover {
        background: var(--primary-pale);
        transform: translateX(4px);
    }

    .timeline-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-pale);
        color: var(--primary);
        flex-shrink: 0;
    }

    .timeline-content {
        flex: 1;
    }

    .timeline-title {
        font-weight: 600;
        color: var(--text);
        margin-bottom: 0.25rem;
    }

    .timeline-time {
        font-size: 0.875rem;
        color: var(--text-light);
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    /* Staggered animations */
    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .main-content-area {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .right-column {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
    }

    @media (max-width: 1024px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }
        
        .stat-card {
            padding: 1.5rem;
        }
        
        .stat-value {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            text-align: center;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-actions {
            grid-template-columns: 1fr;
        }
        
        .right-column {
            grid-template-columns: 1fr;
        }
        
        .summary-stats {
            grid-template-columns: 1fr;
        }
        
        .content-card {
            padding: 1.5rem;
        }
        
        .table {
            min-width: 500px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-content {
            padding: 1rem;
        }
        
        .content-card {
            padding: 1.25rem;
        }
        
        .stat-card {
            padding: 1.25rem;
        }
        
        .action-btn {
            padding: 1.25rem;
            min-height: 100px;
        }
        
        .action-icon {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
    }
</style>

<div class="dashboard-content">
    <!-- Dashboard Header -->
    <div class="dashboard-header animate-fade-in">
        <div class="welcome-section">
            <h1 class="welcome-title">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p class="welcome-subtitle">Berikut adalah ringkasan aktivitas dan statistik inventori Anda hari ini</p>
        </div>
        <div class="date-badge">
            <div class="date-day">{{ date('d') }}</div>
            <div class="date-full">{{ date('F Y') }}</div>
        </div>
    </div>

    <!-- Stats Grid - White Theme dengan Desain Baru -->
    <div class="stats-grid">
        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div class="stat-icon-container">
                    <i class="fas fa-boxes stat-icon"></i>
                </div>
                <div class="stat-trend trend-up">+{{ round(($totalProducts / max($totalProducts - 5, 1) - 1) * 100) }}%</div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $totalProducts }}</div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-description">Terdaftar dalam sistem</div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div class="stat-icon-container">
                    <i class="fas fa-users stat-icon"></i>
                </div>
                <div class="stat-trend trend-up">+2%</div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $totalUsers }}</div>
                <div class="stat-label">Pengguna Aktif</div>
                <div class="stat-description">Akses sistem</div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div class="stat-icon-container">
                    <i class="fas fa-exclamation-triangle stat-icon"></i>
                </div>
                <div class="stat-trend trend-warning">Perhatian</div>
            </div>
            <div class="stat-content">
                <div class="stat-value">{{ $lowStockItems }}</div>
                <div class="stat-label">Stok Menipis</div>
                <div class="stat-description">Perlu restock</div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div class="stat-icon-container">
                    <i class="fas fa-money-bill-wave stat-icon"></i>
                </div>
                <div class="stat-trend trend-up">+8%</div>
            </div>
            <div class="stat-content">
                <div class="stat-value">Rp{{ number_format($totalValue / 1000000, 1, ',', '.') }}JT</div>
                <div class="stat-label">Nilai Inventori</div>
                <div class="stat-description">Total nilai stok</div>
            </div>
        </div>
    </div>

    <!-- Main Content Area - New Layout -->
    <div class="main-content-area">
        <!-- Left Column -->
        <div class="left-column">
            <!-- Quick Actions - New Design -->
            <div class="content-card quick-actions-container">
                <h2 class="section-title"><i class="fas fa-bolt"></i> Akses Cepat</h2>
                <div class="quick-actions">
                    <a href="{{ route('products.create') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <span class="action-text">Tambah Produk Baru</span>
                    </a>
                    <a href="{{ route('stock.in.form') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <span class="action-text">Stok Masuk</span>
                    </a>
                    <a href="{{ route('stock.out.form') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-arrow-up"></i>
                        </div>
                        <span class="action-text">Stok Keluar</span>
                    </a>
                    <a href="{{ route('reports.index') }}" class="action-btn">
                        <div class="action-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <span class="action-text">Laporan & Analisis</span>
                    </a>
                </div>
            </div>

            <!-- Recent Products - New Design -->
            <div class="content-card recent-products-container">
                <h2 class="section-title"><i class="fas fa-clock-rotate-left"></i> Produk Terbaru</h2>
                @if($recentProducts->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>SKU</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentProducts as $product)
                            <tr>
                                <td>
                                    <strong>{{ $product->name }}</strong>
                                    <div class="stock-progress">
                                        <div class="progress-bar">
                                            @php
                                                $percentage = min(100, ($product->stock / max($product->min_stock * 3, 10)) * 100);
                                                $progressClass = $percentage > 70 ? 'progress-high' : ($percentage > 30 ? 'progress-medium' : 'progress-low');
                                            @endphp
                                            <div class="progress-fill {{ $progressClass }}" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td><code>{{ $product->sku ?? 'T/A' }}</code></td>
                                <td><strong>{{ $product->stock }} pcs</strong></td>
                                <td>
                                    @if($product->stock == 0)
                                        <span class="status-badge status-out-of-stock">Stok Habis</span>
                                    @elseif($product->stock <= $product->min_stock)
                                        <span class="status-badge status-low-stock">Stok Menipis</span>
                                    @else
                                        <span class="status-badge status-in-stock">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-box-open"></i>
                    <p>Belum ada produk dalam sistem</p>
                    <a href="{{ route('products.create') }}">
                        <i class="fas fa-plus"></i>
                        Tambah Produk Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-column">
            <!-- Stock Summary - New Design -->
            <div class="content-card">
                <h2 class="section-title"><i class="fas fa-chart-pie"></i> Ringkasan Stok</h2>
                <div class="summary-stats">
                    <div class="summary-stat">
                        <div class="summary-value">{{ $outOfStockItems }}</div>
                        <div class="summary-label">Produk Habis</div>
                    </div>
                    <div class="summary-stat">
                        <div class="summary-value">{{ $lowStockItems }}</div>
                        <div class="summary-label">Stok Menipis</div>
                    </div>
                </div>
            </div>

            <!-- Stock Alerts - New Design -->
            <div class="content-card">
                <h2 class="section-title"><i class="fas fa-bell"></i> Peringatan Stok</h2>
                <div class="stock-alerts">
                    @if($outOfStockItems > 0)
                    <div class="alert-card alert-danger">
                        <i class="fas fa-exclamation-circle alert-icon"></i>
                        <div class="alert-content">
                            <strong>{{ $outOfStockItems }} produk habis stok</strong>
                            <p>Segera lakukan restock untuk melanjutkan penjualan</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($lowStockItems > 0)
                    <div class="alert-card alert-warning">
                        <i class="fas fa-exclamation-triangle alert-icon"></i>
                        <div class="alert-content">
                            <strong>{{ $lowStockItems }} produk stok menipis</strong>
                            <p>Pertimbangkan untuk restock dalam waktu dekat</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($outOfStockItems == 0 && $lowStockItems == 0)
                    <div class="alert-card alert-success">
                        <i class="fas fa-check-circle alert-icon"></i>
                        <div class="alert-content">
                            <strong>Semua produk tercukupi stoknya</strong>
                            <p>Manajemen inventori berjalan dengan baik!</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Activity Timeline - New Feature -->
            <div class="content-card">
                <h2 class="section-title"><i class="fas fa-list-ul"></i> Aktivitas Terbaru</h2>
                <div class="activity-timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">{{ $totalProducts }} produk terdaftar</div>
                            <div class="timeline-time">Total dalam sistem</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">Rp{{ number_format($totalValue / 1000000, 1, ',', '.') }}JT nilai inventori</div>
                            <div class="timeline-time">Total nilai stok</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="timeline-title">{{ $totalUsers }} pengguna aktif</div>
                            <div class="timeline-time">Akses sistem</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effects and animations
        const statCards = document.querySelectorAll('.stat-card');
        const actionBtns = document.querySelectorAll('.action-btn');
        
        // Add loading animation
        setTimeout(() => {
            document.body.classList.add('loaded');
        }, 500);

        // Add click effects to action buttons
        actionBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                const originalText = this.querySelector('.action-text').textContent;
                this.querySelector('.action-text').textContent = 'Membuka...';
                
                setTimeout(() => {
                    this.querySelector('.action-text').textContent = originalText;
                }, 1000);
            });
        });

        // Add real-time clock to date badge
        function updateClock() {
            const now = new Date();
            const dayElement = document.querySelector('.date-day');
            const fullElement = document.querySelector('.date-full');
            
            if (dayElement && fullElement) {
                const options = { 
                    month: 'long', 
                    year: 'numeric',
                    day: 'numeric'
                };
                dayElement.textContent = now.getDate();
                fullElement.textContent = now.toLocaleDateString('id-ID', options);
            }
        }

        updateClock();
        setInterval(updateClock, 60000); // Update every minute
    });
</script>
@endsection