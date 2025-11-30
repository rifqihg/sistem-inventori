@extends('layout.app')

@section('title', $product->name . ' - InventoryPro')
@section('page-title', 'Detail Produk')
@section('title-icon', 'fa-box')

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

    .product-detail-content {
        animation: fadeInUp 0.6s ease-out;
        background: var(--background);
        min-height: 100vh;
        padding: 1.5rem;
    }

    /* Main Card */
    .detail-card {
        background: var(--surface);
        backdrop-filter: blur(20px);
        border-radius: 1.5rem;
        padding: 2.5rem;
        border: 1px solid var(--border);
        box-shadow: 0 8px 32px var(--shadow);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .detail-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    /* Header Section */
    .product-header {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 3rem;
        margin-bottom: 3rem;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .product-header {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
    }

    .product-info {
        flex: 1;
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--text);
        margin-bottom: 0.5rem;
        line-height: 1.2;
    }

    .product-sku {
        color: var(--text-light);
        font-size: 1.1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .product-sku code {
        background: var(--primary-pale);
        color: var(--primary);
        padding: 0.25rem 0.75rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .product-category {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--primary-pale);
        color: var(--primary);
        padding: 0.75rem 1.25rem;
        border-radius: 1rem;
        border: 1px solid var(--primary-light);
        font-size: 0.95rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .product-category:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(109, 40, 217, 0.15);
    }

    /* QR Code Section */
    .qr-section {
        background: var(--surface);
        border-radius: 1.25rem;
        padding: 2rem;
        border: 1px solid var(--border);
        text-align: center;
        box-shadow: 0 4px 16px var(--shadow);
        position: sticky;
        top: 2rem;
    }

    .qr-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--text);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .qr-title i {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .qr-code-container {
        background: white;
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
        display: inline-block;
        border: 1px solid var(--border);
        box-shadow: 0 2px 8px var(--shadow-light);
    }

    .qr-loading {
        color: var(--text-muted);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        justify-content: center;
        min-height: 150px;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2.5rem;
    }

    .stat-item {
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

    .stat-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    .stat-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }

    .stat-label {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text);
        line-height: 1;
    }

    .stat-value.price {
        color: var(--primary);
    }

    /* Status Badge */
    .status-badge {
        padding: 0.75rem 1.25rem;
        border-radius: 1rem;
        font-size: 0.9rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid;
        transition: all 0.3s ease;
    }

    .status-badge:hover {
        transform: scale(1.05);
    }

    .status-available {
        background: var(--secondary-pale);
        color: var(--secondary);
        border-color: var(--secondary-light);
    }

    .status-low {
        background: var(--accent-pale);
        color: var(--accent);
        border-color: var(--accent-light);
    }

    .status-out {
        background: #fef2f2;
        color: var(--danger);
        border-color: #fecaca;
    }

    /* Description Section */
    .description-section {
        background: var(--surface);
        border-radius: 1.25rem;
        padding: 2rem;
        border: 1px solid var(--border);
        margin-bottom: 2rem;
        box-shadow: 0 4px 12px var(--shadow);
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

    .description-content {
        color: var(--text);
        line-height: 1.7;
        font-size: 1rem;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .info-label {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-value {
        color: var(--text);
        font-size: 1rem;
        font-weight: 500;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border);
    }

    .btn {
        padding: 1rem 1.5rem;
        border-radius: 1rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        font-family: inherit;
        box-shadow: 0 4px 12px var(--shadow);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(109, 40, 217, 0.3);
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
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
    }

    .btn-info {
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        color: white;
    }

    .btn-info:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(14, 165, 233, 0.3);
    }

    /* Stock Progress Bar */
    .stock-progress {
        margin-top: 1rem;
    }

    .progress-header {
        display: flex;
        justify-content: between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .progress-label {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .progress-percentage {
        color: var(--primary);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .progress-bar {
        width: 100%;
        height: 8px;
        background: var(--border-light);
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        border-radius: 4px;
        transition: width 0.5s ease;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
    }

    /* Print Styles */
    @media print {
        .no-print {
            display: none !important;
        }
        
        .detail-card {
            box-shadow: none;
            border: 1px solid #000;
        }
        
        .qr-code-container {
            border: 1px solid #000;
        }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-detail-content {
            padding: 1rem;
        }

        .detail-card {
            padding: 1.5rem;
        }
        
        .product-title {
            font-size: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
        }

        .qr-section {
            position: static;
        }
    }

    @media (max-width: 480px) {
        .product-title {
            font-size: 1.75rem;
        }
        
        .stat-item {
            padding: 1.5rem;
        }
        
        .description-section {
            padding: 1.5rem;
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
    .stat-item:nth-child(1) { animation-delay: 0.1s; }
    .stat-item:nth-child(2) { animation-delay: 0.2s; }
    .stat-item:nth-child(3) { animation-delay: 0.3s; }
    .stat-item:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="product-detail-content">
    <div class="detail-card animate-fade-in">
        <!-- Product Header -->
        <div class="product-header">
            <div class="product-info">
                <h1 class="product-title">{{ $product->name }}</h1>
                <div class="product-sku">
                    <i class="fas fa-barcode"></i>
                    <strong>SKU:</strong> 
                    <code>{{ $product->sku ?? 'Tidak ada SKU' }}</code>
                </div>
                <div class="product-category">
                    <i class="fas fa-tag"></i>
                    {{ $product->category }}
                </div>

                <!-- Stock Progress Bar -->
                <div class="stock-progress">
                    <div class="progress-header">
                        <span class="progress-label">Tingkat Stok</span>
                        <span class="progress-percentage">
                            @php
                                $maxStock = max($product->stock, $product->min_stock * 3, 10);
                                $percentage = min(100, ($product->stock / $maxStock) * 100);
                            @endphp
                            {{ round($percentage) }}%
                        </span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="qr-section">
                <div class="qr-title">
                    <i class="fas fa-qrcode"></i>
                    Kode QR Produk
                </div>
                <div class="qr-code-container">
                    <div id="qrCode" class="qr-loading">
                        <i class="fas fa-spinner fa-spin"></i> Membuat QR Code...
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-direction: column;">
                    <button onclick="downloadQRCode()" class="btn btn-success">
                        <i class="fas fa-download"></i>
                        Download QR
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-item animate-fade-in">
                <div class="stat-label">Stok Saat Ini</div>
                <div class="stat-value">{{ $product->stock }} pcs</div>
            </div>
            
            <div class="stat-item animate-fade-in">
                <div class="stat-label">Stok Minimum</div>
                <div class="stat-value">{{ $product->min_stock }} pcs</div>
            </div>
            
            <div class="stat-item animate-fade-in">
                <div class="stat-label">Harga Satuan</div>
                <div class="stat-value price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            </div>
            
            <div class="stat-item animate-fade-in">
                <div class="stat-label">Status Stok</div>
                <div class="stat-value">
                    @if($product->stock == 0)
                        <span class="status-badge status-out">
                            <i class="fas fa-times-circle"></i>
                            Stok Habis
                        </span>
                    @elseif($product->stock < $product->min_stock)
                        <span class="status-badge status-low">
                            <i class="fas fa-exclamation-triangle"></i>
                            Stok Menipis
                        </span>
                    @else
                        <span class="status-badge status-available">
                            <i class="fas fa-check-circle"></i>
                            Stok Tersedia
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description Section -->
        @if($product->description)
        <div class="description-section">
            <h3 class="section-title">
                <i class="fas fa-align-left"></i>
                Deskripsi Produk
            </h3>
            <div class="description-content">
                {{ $product->description }}
            </div>
        </div>
        @endif

        <!-- Product Info Section -->
        <div class="description-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                Informasi Detail
            </h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">ID Produk</span>
                    <span class="info-value">#{{ $product->id }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Dibuat</span>
                    <span class="info-value">{{ $product->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Terakhir Diupdate</span>
                    <span class="info-value">{{ $product->updated_at->format('d M Y H:i') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nilai Inventori</span>
                    <span class="info-value" style="color: var(--primary); font-weight: 600;">
                        Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons no-print">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Daftar
            </a>
            
            @if(auth()->user()?->role === 'admin')
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i>
                Edit Produk
            </a>
            @endif
            
            <button onclick="downloadProductInfo()" class="btn btn-success">
                <i class="fas fa-file-pdf"></i>
                Download Info
            </button>

            <button onclick="printLabel()" class="btn btn-info">
                <i class="fas fa-print"></i>
                Cetak Label
            </button>
        </div>
    </div>
</div>

<!-- Include QRCode.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate QR Code untuk halaman detail
        const qrCodeElement = document.getElementById('qrCode');
        const productData = JSON.stringify({
            id: {{ $product->id }},
            name: "{{ $product->name }}",
            sku: "{{ $product->sku }}",
            price: {{ $product->price }},
            stock: {{ $product->stock }}
        });
        
        // Clear loading message
        qrCodeElement.innerHTML = '';
        
        // Generate QR Code dengan data produk
        new QRCode(qrCodeElement, {
            text: productData,
            width: 150,
            height: 150,
            colorDark: "#1e293b",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    });

    // Download QR Code as PNG
    function downloadQRCode() {
        const canvas = document.querySelector('#qrCode canvas');
        if (canvas) {
            try {
                const link = document.createElement('a');
                link.download = 'QRCode-{{ $product->sku ?? $product->id }}-{{ $product->name }}.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                
                // Show success message
                showNotification('QR Code berhasil diunduh!', 'success');
            } catch (error) {
                showNotification('Error downloading QR code: ' + error.message, 'error');
            }
        } else {
            showNotification('QR Code belum siap. Tunggu sebentar...', 'warning');
        }
    }

    // Print Label dengan QR Code
    function printLabel() {
        const printContent = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Label Produk - {{ $product->name }}</title>
                <style>
                    body { 
                        margin: 0;
                        padding: 0;
                        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                        background: white;
                    }
                    .label-container {
                        width: 80mm;
                        height: 40mm;
                        padding: 3mm;
                        border: 1px solid #333;
                        box-sizing: border-box;
                        margin: 0 auto;
                        background: white;
                    }
                    .label-header {
                        text-align: center;
                        margin-bottom: 2mm;
                        border-bottom: 1px solid #333;
                        padding-bottom: 1mm;
                    }
                    .label-content {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        height: calc(100% - 15px);
                    }
                    .label-info {
                        flex: 1;
                        padding-right: 2mm;
                    }
                    .label-qr {
                        flex-shrink: 0;
                        background: white;
                        padding: 1mm;
                        border: 1px solid #ddd;
                    }
                    .product-name-label {
                        font-size: 10px;
                        font-weight: bold;
                        margin-bottom: 1mm;
                        line-height: 1.2;
                    }
                    .product-sku-label {
                        font-size: 8px;
                        margin-bottom: 1mm;
                        color: #666;
                    }
                    .product-price-label {
                        font-size: 9px;
                        font-weight: bold;
                        color: #000;
                    }
                    .stock-info {
                        font-size: 8px;
                        color: #666;
                    }
                    .company-name {
                        font-size: 7px;
                        color: #999;
                        margin-top: 1mm;
                    }
                    @media print {
                        body {
                            margin: 0;
                            padding: 0;
                        }
                        .label-container {
                            border: 1px solid #000;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="label-container">
                    <div class="label-header">
                        <strong style="font-size: 9px;">LABEL PRODUK</strong>
                    </div>
                    <div class="label-content">
                        <div class="label-info">
                            <div class="product-name-label">{{ Str::limit($product->name, 25) }}</div>
                            <div class="product-sku-label">SKU: {{ $product->sku ?? 'N/A' }}</div>
                            <div class="product-price-label">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <div class="stock-info">Stok: {{ $product->stock }} pcs</div>
                            <div class="company-name">InventoryPro System</div>
                        </div>
                        <div class="label-qr" id="printQrCode"></div>
                    </div>
                </div>
                
                <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"><\/script>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const qrData = 'ID:{{ $product->id }}-SKU:{{ $product->sku ?? "N/A" }}';
                        new QRCode(document.getElementById('printQrCode'), {
                            text: qrData,
                            width: 35,
                            height: 35,
                            colorDark: "#000000",
                            colorLight: "#ffffff",
                            correctLevel: QRCode.CorrectLevel.H
                        });
                    });
                <\/script>
            </body>
            </html>
        `;
        
        const printWindow = window.open('', '_blank', 'width=400,height=300');
        printWindow.document.write(printContent);
        printWindow.document.close();
        
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.print();
                printWindow.close();
            }, 500);
        };
    }

    // Download Product Info
    function downloadProductInfo() {
        const productInfo = `
INFORMASI PRODUK - INVENTORYPRO
===============================

📦 DATA PRODUK
--------------
Nama Produk: {{ $product->name }}
SKU: {{ $product->sku ?? 'Tidak ada SKU' }}
Kategori: {{ $product->category }}

💰 INFORMASI HARGA & STOK
-------------------------
Stok Saat Ini: {{ $product->stock }} pcs
Stok Minimum: {{ $product->min_stock }} pcs
Harga Satuan: Rp {{ number_format($product->price, 0, ',', '.') }}
Nilai Inventori: Rp {{ number_format($product->price * $product->stock, 0, ',', '.') }}

📊 STATUS: @if($product->stock == 0)🔴 STOK HABIS
@elseif($product->stock < $product->min_stock)🟡 STOK MENIPIS
@else)🟢 STOK TERSEDIA
@endif

📝 DESKRIPSI
------------
{{ $product->description ?? 'Tidak ada deskripsi' }}

🔧 INFORMASI SISTEM
-------------------
ID Produk: #{{ $product->id }}
Dibuat: {{ $product->created_at->format('d M Y H:i') }}
Diupdate: {{ $product->updated_at->format('d M Y H:i') }}

---
Generated by InventoryPro System
{{ now()->format('d M Y H:i') }}
        `;
        
        const blob = new Blob([productInfo], { type: 'text/plain' });
        const link = document.createElement('a');
        link.download = 'Info-Produk-{{ $product->name }}-{{ $product->sku ?? $product->id }}.txt';
        link.href = URL.createObjectURL(blob);
        link.click();
        URL.revokeObjectURL(link.href);
        
        showNotification('Informasi produk berhasil diunduh!', 'success');
    }

    // Notification function
    function showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            color: white;
            font-weight: 600;
            z-index: 10000;
            animation: slideInRight 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        
        if (type === 'success') {
            notification.style.background = 'var(--secondary)';
        } else if (type === 'error') {
            notification.style.background = 'var(--danger)';
        } else if (type === 'warning') {
            notification.style.background = 'var(--warning)';
        } else {
            notification.style.background = 'var(--primary)';
        }
        
        notification.textContent = message;
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection