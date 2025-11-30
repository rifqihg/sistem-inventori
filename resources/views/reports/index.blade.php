@extends('layout.app')

@section('title', 'Laporan Stok - InventoryPro')
@section('page-title', 'Laporan Stok')
@section('title-icon', 'fa-chart-line')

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
        --background: #ffffff;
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

    .reports-content {
        animation: fadeInUp 0.6s ease-out;
        background: var(--background);
        min-height: 100vh;
        padding: 1.5rem;
    }

    /* Header Card */
    .header-card {
        background: var(--surface);
        backdrop-filter: blur(20px);
        border-radius: 1.5rem;
        padding: 2.5rem;
        border: 1px solid var(--border);
        margin-bottom: 2rem;
        box-shadow: 0 8px 32px var(--shadow);
        position: relative;
        overflow: hidden;
    }

    .header-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .header-title {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .header-subtitle {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* Filter Card */
    .filter-card {
        background: var(--surface);
        border-radius: 1.5rem;
        padding: 2rem;
        border: 1px solid var(--border);
        margin-bottom: 2rem;
        box-shadow: 0 4px 16px var(--shadow);
    }

    /* Form Elements */
    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }

    @media (max-width: 768px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: var(--text);
        font-size: 0.9rem;
    }

    .form-input, .form-select {
        width: 100%;
        padding: 0.75rem 1rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        color: var(--text);
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
    }

    /* Buttons */
    .btn {
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        font-family: inherit;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
    }

    .btn-secondary {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
    }

    .btn-secondary:hover {
        background: var(--primary-pale);
        border-color: var(--primary-light);
        transform: translateY(-2px);
    }

    .btn-success {
        background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
    }

    .btn-info {
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        color: white;
        box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(14, 165, 233, 0.4);
    }

    /* Table Styles */
    .table-container {
        background: var(--surface);
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid var(--border);
        margin-bottom: 2rem;
        box-shadow: 0 4px 16px var(--shadow);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .table th {
        background: var(--primary-pale);
        padding: 1.25rem 1.5rem;
        text-align: left;
        color: var(--primary);
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--border);
    }

    .table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-light);
        color: var(--text);
        background: var(--surface);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background: var(--primary-pale);
        transform: translateY(-1px);
        transition: all 0.2s ease;
        box-shadow: 0 2px 8px var(--shadow);
    }

    /* Status Badges */
    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        border: 1px solid;
    }

    .status-in {
        background: var(--secondary-pale);
        color: var(--secondary);
        border-color: var(--secondary-light);
    }

    .status-out {
        background: #fef2f2;
        color: var(--danger);
        border-color: #fecaca;
    }

    .status-adjust {
        background: var(--accent-pale);
        color: var(--accent);
        border-color: var(--accent-light);
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        border: none;
        background: var(--surface);
        color: var(--text);
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.75rem;
        text-decoration: none;
        border: 1px solid var(--border);
        font-weight: 600;
    }

    .action-btn:hover {
        background: var(--primary-pale);
        border-color: var(--primary-light);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px var(--shadow);
    }

    .action-btn.print {
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        color: white;
        border: none;
    }

    .action-btn.qr {
        background: linear-gradient(135deg, var(--secondary), var(--secondary-light));
        color: white;
        border: none;
    }

    /* Product Icon */
    .product-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(109, 40, 217, 0.2);
    }

    .product-icon i {
        color: white;
        font-size: 1rem;
    }

    /* Empty State */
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
        margin-bottom: 1rem;
        color: var(--text);
    }

    /* Table Footer */
    .table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--surface);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .pagination-info {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .pagination-buttons {
        display: flex;
        gap: 0.5rem;
    }

    .pagination-btn {
        padding: 0.5rem 0.75rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.5rem;
        color: var(--text);
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .pagination-btn:hover {
        background: var(--primary-pale);
        border-color: var(--primary-light);
    }

    .pagination-btn.active {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        border-color: var(--primary);
    }

    /* Stock Status */
    .stock-status {
        font-weight: 700;
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .stock-low {
        background: var(--accent-pale);
        color: var(--accent);
        border: 1px solid var(--accent-light);
    }

    .stock-out {
        background: #fef2f2;
        color: var(--danger);
        border: 1px solid #fecaca;
    }

    .stock-good {
        background: var(--secondary-pale);
        color: var(--secondary);
        border: 1px solid var(--secondary-light);
    }

    /* Summary Cards */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .summary-card {
        background: var(--surface);
        padding: 2rem;
        border-radius: 1.25rem;
        border: 1px solid var(--border);
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 12px var(--shadow);
    }

    .summary-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .summary-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 12px rgba(109, 40, 217, 0.2);
    }

    .summary-icon i {
        color: white;
        font-size: 1.5rem;
    }

    .summary-label {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .summary-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1;
    }

    /* Print Styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .action-buttons {
            display: none !important;
        }
        
        .table-container {
            box-shadow: none;
            border: 1px solid #000;
        }
        
        .summary-grid {
            display: none !important;
        }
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
    .summary-card:nth-child(1) { animation-delay: 0.1s; }
    .summary-card:nth-child(2) { animation-delay: 0.2s; }
    .summary-card:nth-child(3) { animation-delay: 0.3s; }
    .summary-card:nth-child(4) { animation-delay: 0.4s; }

    @media (max-width: 768px) {
        .reports-content {
            padding: 1rem;
        }
        
        .header-card {
            padding: 1.5rem;
        }
        
        .filter-card {
            padding: 1.5rem;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .table {
            font-size: 0.8rem;
            min-width: 800px;
        }
        
        .table th, .table td {
            padding: 1rem;
        }
        
        .table-footer {
            flex-direction: column;
            text-align: center;
        }
        
        .action-buttons {
            flex-direction: column;
            width: 100%;
        }
        
        .action-btn {
            justify-content: center;
            width: 100%;
        }
        
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }

    /* New Section Header */
    .section-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--border-light);
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title i {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
</style>

<div class="reports-content">
    <!-- Header Section -->
    <div class="header-card animate-fade-in">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div class="flex-1">
                <h1 class="header-title">
                    <i class="fas fa-chart-line"></i>
                    Laporan Transaksi Stok
                </h1>
                <p class="header-subtitle">
                    Pantau semua aktivitas transaksi stok produk dalam inventori
                </p>
            </div>
            <div class="action-buttons no-print">
                <button onclick="printReport()" class="btn btn-info">
                    <i class="fas fa-print"></i>
                    Cetak Laporan
                </button>
                <button onclick="exportToPDF()" class="btn btn-success">
                    <i class="fas fa-file-pdf"></i>
                    Export PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="summary-grid animate-fade-in">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="summary-label">Total Transaksi</div>
            <div class="summary-value">{{ $transactions->total() }}</div>
        </div>
        
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="summary-label">Stok Masuk</div>
            <div class="summary-value" style="color: var(--success);">
                {{ $transactions->where('type', 'in')->sum('quantity') }}
            </div>
        </div>
        
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="summary-label">Stok Keluar</div>
            <div class="summary-value" style="color: var(--danger);">
                {{ $transactions->where('type', 'out')->sum('quantity') }}
            </div>
        </div>
        
        <div class="summary-card">
            <div class="summary-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="summary-label">Produk Terlibat</div>
            <div class="summary-value" style="color: var(--primary);">
                {{ $transactions->groupBy('product_id')->count() }}
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-card animate-fade-in no-print">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-filter"></i>
                Filter Laporan
            </h2>
        </div>
        <form method="GET" action="{{ route('reports.index') }}">
            <div class="filter-grid">
                <div class="form-group">
                    <label for="from" class="form-label">
                        <i class="fas fa-calendar-alt"></i>
                        Dari Tanggal
                    </label>
                    <input type="date" 
                           id="from" 
                           name="from" 
                           class="form-input" 
                           value="{{ request('from') }}">
                </div>

                <div class="form-group">
                    <label for="to" class="form-label">
                        <i class="fas fa-calendar-alt"></i>
                        Sampai Tanggal
                    </label>
                    <input type="date" 
                           id="to" 
                           name="to" 
                           class="form-input" 
                           value="{{ request('to') }}">
                </div>

                <div class="form-group">
                    <label for="product_id" class="form-label">
                        <i class="fas fa-box"></i>
                        Produk
                    </label>
                    <select id="product_id" name="product_id" class="form-select">
                        <option value="">Semua Produk</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                {{ $p->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-filter"></i>
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Results Section -->
    <div class="filter-card animate-fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-list"></i>
                Data Transaksi
            </h2>
            <div class="pagination-info">
                Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} transaksi
            </div>
        </div>

        <!-- Table Container -->
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Stok Akhir</th>
                        <th>User</th>
                        <th>Keterangan</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $transaction)
                    <tr class="animate-fade-in">
                        <td>
                            <div style="font-weight: 600; color: var(--text);">{{ $transaction->created_at->format('d M Y') }}</div>
                            <div style="color: var(--text-light); font-size: 0.75rem;">{{ $transaction->created_at->format('H:i') }}</div>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="product-icon">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 700; color: var(--text);">{{ $transaction->product->name }}</div>
                                    <div style="color: var(--text-light); font-size: 0.75rem;">
                                        SKU: {{ $transaction->product->sku ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($transaction->type === 'in')
                                <span class="status-badge status-in">
                                    <i class="fas fa-arrow-down"></i>
                                    Masuk
                                </span>
                            @elseif($transaction->type === 'out')
                                <span class="status-badge status-out">
                                    <i class="fas fa-arrow-up"></i>
                                    Keluar
                                </span>
                            @else
                                <span class="status-badge status-adjust">
                                    <i class="fas fa-adjust"></i>
                                    Penyesuaian
                                </span>
                            @endif
                        </td>
                        <td style="font-weight: 700; {{ $transaction->type === 'in' ? 'color: var(--success);' : 'color: var(--danger);' }}">
                            {{ $transaction->type === 'in' ? '+' : '-' }}{{ $transaction->quantity }}
                        </td>
                        <td style="font-weight: 600;">
                            @php
                                $currentStock = $transaction->ending_stock ?? $transaction->product->stock;
                            @endphp
                            <span class="stock-status {{ $currentStock == 0 ? 'stock-out' : ($currentStock <= $transaction->product->min_stock ? 'stock-low' : 'stock-good') }}">
                                <i class="fas fa-box"></i>
                                {{ $currentStock }} pcs
                            </span>
                        </td>
                        <td>
                            <div style="color: var(--text); font-weight: 700;">{{ $transaction->user->name }}</div>
                            <div style="color: var(--text-light); font-size: 0.75rem;">
                                <span class="status-badge" style="background: var(--primary-pale); color: var(--primary); border-color: var(--primary-light); padding: 0.25rem 0.5rem; font-size: 0.7rem;">
                                    {{ $transaction->user->role }}
                                </span>
                            </div>
                        </td>
                        <td style="color: var(--text-light); font-size: 0.85rem;">
                            {{ $transaction->notes ?? '-' }}
                        </td>
                        <td class="no-print">
                            <div class="action-buttons">
                                <button onclick="printTransactionLabel('{{ $transaction->id }}', '{{ $transaction->product->name }}', '{{ $transaction->product->sku }}', '{{ $transaction->type }}', '{{ $transaction->quantity }}', '{{ $transaction->created_at->format('d M Y H:i') }}', '{{ $transaction->user->name }}')" 
                                        class="action-btn print"
                                        title="Cetak Label Transaksi">
                                    <i class="fas fa-print"></i>
                                    Label
                                </button>
                                <button onclick="downloadProductQR('{{ $transaction->product->id }}', '{{ $transaction->product->name }}', '{{ $transaction->product->sku }}')" 
                                        class="action-btn qr"
                                        title="Download QR Code">
                                    <i class="fas fa-qrcode"></i>
                                    QR
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-chart-bar"></i>
                                <h3>Tidak ada transaksi</h3>
                                <p>Belum ada transaksi stok yang tercatat dalam periode yang dipilih</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Table Footer -->
        <div class="table-footer no-print">
            <div class="pagination-info">
                Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}
            </div>
            <div class="pagination-buttons">
                @if($transactions->onFirstPage())
                    <span class="pagination-btn" style="opacity: 0.5; cursor: not-allowed;">
                        <i class="fas fa-chevron-left"></i>
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}{{ request()->getQueryString() ? '&' . request()->getQueryString() : '' }}" class="pagination-btn">
                        <i class="fas fa-chevron-left"></i>
                        Sebelumnya
                    </a>
                @endif

                @foreach(range(1, $transactions->lastPage()) as $page)
                    @if($page == $transactions->currentPage())
                        <span class="pagination-btn active">{{ $page }}</span>
                    @else
                        <a href="{{ $transactions->url($page) }}{{ request()->getQueryString() ? '&' . request()->getQueryString() : '' }}" class="pagination-btn">{{ $page }}</a>
                    @endif
                @endforeach

                @if($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}{{ request()->getQueryString() ? '&' . request()->getQueryString() : '' }}" class="pagination-btn">
                        Selanjutnya
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span class="pagination-btn" style="opacity: 0.5; cursor: not-allowed;">
                        Selanjutnya
                        <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Include QRCode.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set default dates if not set
        const fromInput = document.getElementById('from');
        const toInput = document.getElementById('to');
        
        if (!fromInput.value) {
            const oneWeekAgo = new Date();
            oneWeekAgo.setDate(oneWeekAgo.getDate() - 7);
            fromInput.value = oneWeekAgo.toISOString().split('T')[0];
        }
        
        if (!toInput.value) {
            toInput.value = new Date().toISOString().split('T')[0];
        }

        // Add animation to table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
        });
    });

    // Print transaction label (menampilkan jumlah keluar/masuk)
    function printTransactionLabel(transactionId, productName, productSku, type, quantity, date, userName) {
        // Bersihkan karakter khusus dari string
        const cleanProductName = productName.replace(/[^\w\s]/gi, '');
        const cleanProductSku = (productSku || 'N/A').replace(/[^\w\s]/gi, '');
        const cleanUserName = userName.replace(/[^\w\s]/gi, '');
        
        const transactionType = type === 'in' ? 'MASUK' : 'KELUAR';
        const quantityText = type === 'in' ? `+${quantity}` : `-${quantity}`;
        const typeColor = type === 'in' ? '#10b981' : '#ef4444';
        
        // Buat data QR code yang sederhana dan mudah di-scan
        const qrData = `TRX:${transactionId}|PROD:${cleanProductSku}|TYPE:${transactionType}|QTY:${quantity}|DATE:${date}`;
        
        const printContent = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Label Transaksi - ${cleanProductName}</title>
                <style>
                    body { 
                        margin: 0;
                        padding: 0;
                        font-family: Arial, sans-serif;
                        background: white;
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                    .label-container {
                        width: 80mm;
                        height: 60mm;
                        padding: 4mm;
                        border: 2px solid #000;
                        box-sizing: border-box;
                        margin: 0 auto;
                    }
                    .label-header {
                        text-align: center;
                        margin-bottom: 3mm;
                        border-bottom: 1px solid #000;
                        padding-bottom: 2mm;
                        font-weight: bold;
                        font-size: 14px;
                    }
                    .transaction-type {
                        text-align: center;
                        font-size: 16px;
                        font-weight: bold;
                        margin: 3mm 0;
                        padding: 2mm;
                        border-radius: 4px;
                        color: white;
                    }
                    .label-content {
                        display: flex;
                        flex-direction: column;
                        gap: 2mm;
                    }
                    .label-row {
                        display: flex;
                        justify-content: space-between;
                        font-size: 11px;
                    }
                    .label-label {
                        font-weight: bold;
                        color: #666;
                    }
                    .label-value {
                        font-weight: 600;
                    }
                    .quantity-display {
                        text-align: center;
                        font-size: 20px;
                        font-weight: bold;
                        margin: 2mm 0;
                        padding: 3mm;
                        border: 2px solid ${typeColor};
                        border-radius: 8px;
                        background: ${type === 'in' ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)'};
                        color: ${typeColor};
                    }
                    .qr-section {
                        text-align: center;
                        margin-top: 2mm;
                        padding-top: 2mm;
                        border-top: 1px dashed #ccc;
                    }
                    .qr-container {
                        background: white;
                        padding: 2mm;
                        display: inline-block;
                        border: 1px solid #ddd;
                    }
                    .company-name {
                        text-align: center;
                        font-size: 8px;
                        color: #999;
                        margin-top: 2mm;
                    }
                    @media print {
                        body {
                            margin: 0;
                            padding: 0;
                        }
                        .label-container {
                            border: 2px solid #000;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="label-container">
                    <div class="label-header">
                        LABEL TRANSAKSI STOK
                    </div>
                    
                    <div class="transaction-type" style="background: ${typeColor};">
                        STOK ${transactionType}
                    </div>
                    
                    <div class="quantity-display">
                        ${quantityText} pcs
                    </div>
                    
                    <div class="label-content">
                        <div class="label-row">
                            <span class="label-label">Produk:</span>
                            <span class="label-value">${cleanProductName}</span>
                        </div>
                        <div class="label-row">
                            <span class="label-label">SKU:</span>
                            <span class="label-value">${cleanProductSku}</span>
                        </div>
                        <div class="label-row">
                            <span class="label-label">Tanggal:</span>
                            <span class="label-value">${date}</span>
                        </div>
                        <div class="label-row">
                            <span class="label-label">User:</span>
                            <span class="label-value">${cleanUserName}</span>
                        </div>
                        <div class="label-row">
                            <span class="label-label">ID Transaksi:</span>
                            <span class="label-value">#${transactionId}</span>
                        </div>
                    </div>
                    
                    <div class="qr-section">
                        <div class="qr-container">
                            <div id="printQrCode"></div>
                        </div>
                        <div style="font-size: 8px; margin-top: 1mm;">Scan untuk verifikasi</div>
                    </div>
                    
                    <div class="company-name">
                        InventoryPro System - ${new Date().getFullYear()}
                    </div>
                </div>
                
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Pastikan QR code digenerate dengan benar
                        const qrElement = document.getElementById('printQrCode');
                        if (qrElement) {
                            // Hapus konten sebelumnya jika ada
                            qrElement.innerHTML = '';
                            
                            // Generate QR code dengan pengaturan yang optimal
                            new QRCode(qrElement, {
                                text: '${qrData}',
                                width: 60,
                                height: 60,
                                colorDark: '#000000',
                                colorLight: '#ffffff',
                                correctLevel: QRCode.CorrectLevel.M
                            });
                            
                            console.log('QR Code generated with data:', '${qrData}');
                        }
                        
                        // Auto print setelah QR code selesai digenerate
                        setTimeout(() => {
                            window.print();
                        }, 800);
                    });
                <\/script>
            </body>
            </html>
        `;
        
        const printWindow = window.open('', '_blank', 'width=400,height=400');
        printWindow.document.write(printContent);
        printWindow.document.close();
    }

    // Download product QR code
    function downloadProductQR(productId, productName, productSku) {
        // Bersihkan karakter khusus
        const cleanProductName = productName.replace(/[^\w\s]/gi, '');
        const cleanProductSku = (productSku || productId.toString()).replace(/[^\w\s]/gi, '');
        
        const qrData = `PROD:${cleanProductSku}`;
        const qrContainer = document.createElement('div');
        
        new QRCode(qrContainer, {
            text: qrData,
            width: 200,
            height: 200,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
        
        setTimeout(() => {
            const canvas = qrContainer.querySelector('canvas');
            if (canvas) {
                try {
                    const link = document.createElement('a');
                    link.download = `QRCode-${cleanProductSku}-${cleanProductName}.png`;
                    link.href = canvas.toDataURL('image/png');
                    link.click();
                } catch (error) {
                    alert('Error downloading QR code: ' + error.message);
                }
            }
        }, 500);
    }

    // Print report
    function printReport() {
        window.print();
    }

    // Export to PDF (simplified version)
    function exportToPDF() {
        alert('Fitur export PDF akan segera tersedia!');
        // In a real implementation, you would use a PDF generation library
        // like jsPDF or make an API call to generate PDF on the server
    }

    // Helper function to format numbers
    function formatNumber(num) {
        return parseInt(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endsection