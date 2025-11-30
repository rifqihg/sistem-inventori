@extends('layout.app')

@section('title', 'Daftar Produk - InventoryPro')
@section('page-title', 'Manajemen Produk')
@section('title-icon', 'fa-boxes')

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
        --background: #f8fafc;
        --surface: #ffffff;
        --text: #1e293b;
        --text-light: #64748b;
        --border: #e2e8f0;
        --shadow: rgba(0, 0, 0, 0.08);
        --shadow-light: rgba(0, 0, 0, 0.04);
    }

    .products-content {
        background: var(--background);
        min-height: 100vh;
        padding: 1.5rem;
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Success Alert */
    .alert-success {
        background: linear-gradient(135deg, var(--secondary-pale), #ecfdf5);
        border: 1px solid var(--secondary-light);
        color: var(--secondary);
        padding: 1.25rem 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 4px 12px var(--shadow-light);
        border-left: 4px solid var(--secondary);
    }

    /* Header Section */
    .header-section {
        background: var(--surface);
        border-radius: 1.25rem;
        padding: 2rem;
        border: 1px solid var(--border);
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px var(--shadow-light);
        position: relative;
        overflow: hidden;
    }

    .header-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .page-title i {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 2rem;
    }

    .page-description {
        color: var(--text-light);
        font-size: 1rem;
        margin-bottom: 2rem;
        line-height: 1.6;
        max-width: 600px;
    }

    /* Stats Grid - Enhanced with Icons and Visual Elements */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.25rem;
    }

    .stat-item {
        background: linear-gradient(135deg, var(--surface) 0%, #fafafa 100%);
        padding: 1.75rem 1.5rem;
        border-radius: 1rem;
        border: 1px solid var(--border);
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .stat-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px var(--shadow);
    }

    .stat-item:hover::before {
        transform: scaleX(1);
    }

    /* Background decorative elements */
    .stat-item::after {
        content: '';
        position: absolute;
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-pale) 0%, transparent 70%);
        top: -20px;
        right: -20px;
        opacity: 0.3;
        z-index: 0;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        position: relative;
        z-index: 1;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px var(--shadow-light);
        transition: all 0.3s ease;
    }

    .stat-item:hover .stat-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .stat-icon.total {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: white;
    }

    .stat-icon.available {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
        color: white;
    }

    .stat-icon.low {
        background: linear-gradient(135deg, var(--accent-light) 0%, #fbbf24 100%);
        color: white;
    }

    .stat-icon.out {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
    }

    .stat-number {
        font-size: 2.25rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        line-height: 1;
        position: relative;
        z-index: 1;
    }

    .stat-item:nth-child(1) .stat-number { color: var(--primary); }
    .stat-item:nth-child(2) .stat-number { color: var(--secondary); }
    .stat-item:nth-child(3) .stat-number { color: var(--accent); }
    .stat-item:nth-child(4) .stat-number { color: #ef4444; }

    .stat-label {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
        position: relative;
        z-index: 1;
    }

    /* Progress indicator for stock levels */
    .stat-progress {
        width: 60%;
        height: 4px;
        background: var(--border);
        border-radius: 2px;
        margin-top: 0.75rem;
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .stat-progress-fill {
        height: 100%;
        border-radius: 2px;
        transition: width 0.8s ease;
    }

    /* Main Content */
    .content-section {
        background: var(--surface);
        border-radius: 1.25rem;
        padding: 2rem;
        border: 1px solid var(--border);
        box-shadow: 0 8px 25px var(--shadow-light);
        position: relative;
        overflow: hidden;
    }

    .content-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    /* Search and Filter - Improved */
    .search-filter-container {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        margin-bottom: 2rem;
        background: var(--background);
        padding: 1.5rem;
        border-radius: 1rem;
        border: 1px solid var(--border);
    }

    .search-box {
        position: relative;
        width: 100%;
    }

    .search-input {
        width: 100%;
        padding: 1rem 1rem 1rem 3rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.875rem;
        color: var(--text);
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px var(--shadow-light);
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1);
        transform: translateY(-1px);
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 1.1rem;
    }

    .filter-row {
        display: flex;
        gap: 1rem;
        width: 100%;
        flex-wrap: wrap;
        align-items: center;
    }

    .filter-select {
        padding: 1rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.875rem;
        color: var(--text);
        font-size: 0.9rem;
        flex: 1;
        min-width: 150px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px var(--shadow-light);
    }

    .filter-select:focus {
        outline: none;
        border-color: var(--primary);
        transform: translateY(-1px);
    }

    /* Table Styles - Improved */
    .table-container {
        background: var(--surface);
        border-radius: 1rem;
        border: 1px solid var(--border);
        overflow: hidden;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 12px var(--shadow-light);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.92rem;
    }

    .table th {
        background: linear-gradient(135deg, var(--background) 0%, #f1f5f9 100%);
        padding: 1.25rem 1.5rem;
        text-align: left;
        color: var(--text-light);
        font-weight: 600;
        font-size: 0.85rem;
        border-bottom: 1px solid var(--border);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        color: var(--text);
        vertical-align: middle;
        transition: background-color 0.2s ease;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover td {
        background: var(--primary-pale);
    }

    /* Status Badges - Improved */
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
    }

    .status-badge:hover {
        transform: scale(1.05);
    }

    .status-available {
        background: linear-gradient(135deg, #d1fae5, #ecfdf5);
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .status-low {
        background: linear-gradient(135deg, #fef3c7, #fffbeb);
        color: #92400e;
        border: 1px solid #fcd34d;
    }

    .status-out {
        background: linear-gradient(135deg, #fee2e2, #fef2f2);
        color: #991b1b;
        border: 1px solid #fca5a5;
    }

    /* Action Buttons - Improved */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .btn {
        padding: 0.6rem 0.8rem;
        border-radius: 0.75rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.85rem;
        box-shadow: 0 2px 6px var(--shadow-light);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px var(--shadow);
    }

    .btn-view {
        background: linear-gradient(135deg, #dbeafe, #e0f2fe);
        color: #1e40af;
        border: 1px solid #bfdbfe;
    }

    .btn-edit {
        background: linear-gradient(135deg, #d1fae5, #dcfce7);
        color: #065f46;
        border: 1px solid #a7f3d0;
    }

    .btn-delete {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        padding: 0.875rem 1.5rem;
        border-radius: 0.875rem;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        box-shadow: 0 4px 15px rgba(109, 40, 217, 0.3);
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(109, 40, 217, 0.4);
        background: linear-gradient(135deg, var(--primary-light), var(--primary));
    }

    .btn-reset {
        background: linear-gradient(135deg, #f3f4f6, #f9fafb);
        color: var(--text);
        border: 1px solid var(--border);
        padding: 1rem 1.25rem;
        border-radius: 0.875rem;
    }

    /* Empty State - Improved */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-light);
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state h3 {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: var(--text);
    }

    .empty-state p {
        margin-bottom: 2rem;
        font-size: 1rem;
        line-height: 1.6;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Footer */
    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
    }

    .item-count {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .item-count span {
        color: var(--primary);
        font-weight: 700;
    }

    /* Product Info Styling */
    .product-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .product-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .product-icon i {
        color: white;
        font-size: 1.1rem;
    }

    .product-details {
        flex: 1;
    }

    .product-name {
        font-weight: 700;
        color: var(--text);
        margin-bottom: 0.25rem;
        font-size: 1rem;
    }

    .product-sku {
        color: var(--text-light);
        font-size: 0.85rem;
    }

    /* Price Styling */
    .price {
        font-weight: 700;
        color: var(--primary);
        font-size: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .products-content {
            padding: 1rem;
        }

        .header-section,
        .content-section {
            padding: 1.5rem;
            border-radius: 1rem;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .filter-row {
            flex-direction: column;
        }

        .filter-select {
            min-width: auto;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 0.75rem;
        }

        .table {
            min-width: 600px;
        }

        .action-buttons {
            flex-wrap: wrap;
            justify-content: center;
        }

        .table-footer {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
        }

        .stat-number {
            font-size: 2rem;
        }
    }

    @media (max-width: 480px) {
        .header-section,
        .content-section {
            padding: 1.25rem;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .page-title i {
            font-size: 1.75rem;
        }

        .search-filter-container {
            padding: 1.25rem;
        }

        .stat-item {
            padding: 1.5rem 1.25rem;
        }

        .stat-number {
            font-size: 1.75rem;
        }
    }

    /* Animation for table rows */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table tbody tr {
        animation: slideIn 0.3s ease forwards;
    }

    .table tbody tr:nth-child(1) { animation-delay: 0.05s; }
    .table tbody tr:nth-child(2) { animation-delay: 0.1s; }
    .table tbody tr:nth-child(3) { animation-delay: 0.15s; }
    .table tbody tr:nth-child(4) { animation-delay: 0.2s; }
    .table tbody tr:nth-child(5) { animation-delay: 0.25s; }

    /* Animation for stats */
    @keyframes statPulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .stat-item {
        animation: statPulse 2s ease-in-out;
    }

    .stat-item:nth-child(1) { animation-delay: 0.1s; }
    .stat-item:nth-child(2) { animation-delay: 0.2s; }
    .stat-item:nth-child(3) { animation-delay: 0.3s; }
    .stat-item:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="products-content">
    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert-success">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Header Section -->
    <div class="header-section">
        <div class="page-header">
            <h1 class="page-title">
                <i class="fas fa-boxes"></i>
                Manajemen Produk
            </h1>
            
            @if(auth()->user()?->role === 'admin')
            <a href="{{ route('products.create') }}" class="btn-primary">
                <i class="fas fa-plus"></i>
                Tambah Produk Baru
            </a>
            @endif
        </div>

        <p class="page-description">
            Kelola produk dan stok inventori Anda dengan mudah. Semua perubahan tersimpan otomatis dan aman.
        </p>

        <!-- Stats Overview - Enhanced with Icons and Visual Elements -->
        @php
            // Perbaikan logika perhitungan statistik
            $totalProducts = $products->count();
            $availableProducts = $products->filter(function($product) {
                return $product->stock > 0 && $product->stock >= $product->min_stock;
            })->count();
            $lowStockProducts = $products->filter(function($product) {
                return $product->stock > 0 && $product->stock < $product->min_stock;
            })->count();
            $outOfStockProducts = $products->filter(function($product) {
                return $product->stock == 0;
            })->count();
        @endphp

        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-icon total">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-number">{{ $totalProducts }}</div>
                <div class="stat-label">Total Produk</div>
                <div class="stat-progress">
                    <div class="stat-progress-fill" style="width: 100%; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);"></div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon available">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $availableProducts }}</div>
                <div class="stat-label">Stok Tersedia</div>
                <div class="stat-progress">
                    <div class="stat-progress-fill" style="width: {{ $totalProducts > 0 ? ($availableProducts / $totalProducts) * 100 : 0 }}%; background: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);"></div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon low">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number">{{ $lowStockProducts }}</div>
                <div class="stat-label">Stok Menipis</div>
                <div class="stat-progress">
                    <div class="stat-progress-fill" style="width: {{ $totalProducts > 0 ? ($lowStockProducts / $totalProducts) * 100 : 0 }}%; background: linear-gradient(135deg, var(--accent-light) 0%, #fbbf24 100%);"></div>
                </div>
            </div>
            <div class="stat-item">
                <div class="stat-icon out">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-number">{{ $outOfStockProducts }}</div>
                <div class="stat-label">Stok Habis</div>
                <div class="stat-progress">
                    <div class="stat-progress-fill" style="width: {{ $totalProducts > 0 ? ($outOfStockProducts / $totalProducts) * 100 : 0 }}%; background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Table Section -->
    <div class="content-section">
        <!-- Search and Filters -->
        <div class="search-filter-container">
            <div class="search-box">
                <i class="fas fa-search search-icon"></i>
                <input type="text" 
                       id="searchInput"
                       class="search-input" 
                       placeholder="Cari produk berdasarkan nama, SKU, atau deskripsi...">
            </div>
            
            <div class="filter-row">
                <select class="filter-select" id="categoryFilter">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
                
                <select class="filter-select" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="available">Stok Tersedia</option>
                    <option value="low">Stok Menipis</option>
                    <option value="out">Stok Habis</option>
                </select>

                <button class="btn btn-reset" id="resetFilters">
                    <i class="fas fa-refresh"></i>
                    Reset Filter
                </button>
            </div>
        </div>

        <!-- Products Table -->
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    @php
                        // Perbaikan logika penentuan status
                        $status = '';
                        if ($product->stock == 0) {
                            $status = 'out';
                        } elseif ($product->stock > 0 && $product->stock < $product->min_stock) {
                            $status = 'low';
                        } else {
                            $status = 'available';
                        }
                    @endphp
                    <tr class="product-row" 
                        data-status="{{ $status }}"
                        data-category="{{ $product->category }}"
                        data-search="{{ strtolower($product->name . ' ' . ($product->sku ?? '') . ' ' . ($product->description ?? '')) }}">
                        <td>
                            <div class="product-info">
                                <div class="product-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="product-details">
                                    <div class="product-name">{{ $product->name }}</div>
                                    @if($product->sku)
                                    <div class="product-sku">{{ $product->sku }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color: var(--text-light); font-size: 0.9rem; font-weight: 500;">
                                {{ $product->category }}
                            </span>
                        </td>
                        <td>
                            @if($status == 'out')
                                <span class="status-badge status-out">
                                    <i class="fas fa-times-circle"></i>
                                    Habis
                                </span>
                            @elseif($status == 'low')
                                <span class="status-badge status-low">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    {{ $product->stock }} pcs
                                </span>
                            @else
                                <span class="status-badge status-available">
                                    <i class="fas fa-check-circle"></i>
                                    {{ $product->stock }} pcs
                                </span>
                            @endif
                        </td>
                        <td>
                            <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @if(auth()->user()?->role === 'admin')
                            <div class="action-buttons">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-view" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-edit" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus produk {{ $product->name }}?')"
                                            class="btn btn-delete" title="Hapus Produk">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            @else
                            <div class="action-buttons">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-view">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <span class="btn" style="background: #f3f4f6; color: #9ca3af; cursor: not-allowed;" title="Akses Terbatas">
                                    <i class="fas fa-lock"></i>
                                </span>
                            </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-box-open"></i>
                                <h3>Belum Ada Produk</h3>
                                <p>Mulai kelola inventori Anda dengan menambahkan produk pertama</p>
                                @if(auth()->user()?->role === 'admin')
                                <a href="{{ route('products.create') }}" class="btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Tambah Produk Pertama
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="table-footer">
            <div class="item-count">
                Menampilkan <span id="visibleCount">{{ $products->count() }}</span> dari {{ $products->count() }} produk
            </div>
            <div style="color: var(--text-light); font-size: 0.85rem;">
                <i class="fas fa-info-circle"></i> Klik pada produk untuk melihat detail
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        const resetFilters = document.getElementById('resetFilters');
        const tableRows = document.querySelectorAll('.product-row');
        const visibleCount = document.getElementById('visibleCount');
        
        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const categoryValue = categoryFilter.value;
            const statusValue = statusFilter.value;
            
            let count = 0;
            
            tableRows.forEach(row => {
                const searchData = row.getAttribute('data-search') || row.textContent.toLowerCase();
                const rowCategory = row.getAttribute('data-category');
                const rowStatus = row.getAttribute('data-status');
                
                const matchesSearch = searchData.includes(searchTerm);
                const matchesCategory = !categoryValue || rowCategory === categoryValue;
                const matchesStatus = !statusValue || rowStatus === statusValue;
                
                if (matchesSearch && matchesCategory && matchesStatus) {
                    row.style.display = '';
                    count++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            visibleCount.textContent = count;
        }
        
        // Search functionality
        if (searchInput) {
            searchInput.addEventListener('input', filterProducts);
        }
        
        // Category filter functionality
        if (categoryFilter) {
            categoryFilter.addEventListener('change', filterProducts);
        }
        
        // Status filter functionality - PERBAIKAN: Pastikan filter status bekerja
        if (statusFilter) {
            statusFilter.addEventListener('change', function() {
                filterProducts();
            });
        }
        
        // Reset filters
        if (resetFilters) {
            resetFilters.addEventListener('click', function() {
                searchInput.value = '';
                categoryFilter.value = '';
                statusFilter.value = '';
                filterProducts();
            });
        }
        
        // Add hover effects to table rows
        tableRows.forEach(row => {
            row.addEventListener('click', function() {
                const viewBtn = this.querySelector('.btn-view');
                if (viewBtn) {
                    viewBtn.click();
                }
            });
            
            row.style.cursor = 'pointer';
        });

        // Add focus effect to search input
        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });
            
            searchInput.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        }
        
        // Initial filter count
        filterProducts();

        // Debug info untuk memastikan filter bekerja
        console.log('Total rows:', tableRows.length);
        console.log('Status filter options:', statusFilter.options);
    });
</script>
@endsection