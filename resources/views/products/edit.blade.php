@extends('layout.app')

@section('title', 'Edit Produk - InventoryPro')
@section('page-title', 'Edit Produk')
@section('title-icon', 'fa-edit')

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

    .edit-product-content {
        animation: fadeInUp 0.6s ease-out;
        background: var(--background);
        min-height: 100vh;
        padding: 1.5rem;
    }

    /* Form Card - White Theme */
    .form-card {
        background: var(--surface);
        backdrop-filter: blur(20px);
        border-radius: 1.5rem;
        padding: 2.5rem;
        border: 1px solid var(--border);
        box-shadow: 0 8px 32px var(--shadow);
        max-width: 800px;
        margin: 0 auto;
    }

    /* Form Header */
    .form-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .form-title {
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 50%, var(--accent-light) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1rem;
    }

    .form-subtitle {
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* Form Elements */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: var(--text);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label .required {
        color: var(--danger);
        font-size: 0.8rem;
    }

    .form-input {
        width: 100%;
        padding: 1rem 1.2rem;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1rem;
        color: var(--text);
        font-size: 0.95rem;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        font-family: 'Instrument Sans', sans-serif;
        box-shadow: 0 2px 4px var(--shadow-light);
    }

    .form-input:focus {
        outline: none;
        border-color: var(--primary);
        background: var(--surface);
        box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.15);
        transform: translateY(-2px);
    }

    .form-input::placeholder {
        color: var(--text-muted);
    }

    textarea.form-input {
        resize: vertical;
        min-height: 120px;
    }

    /* Error Messages */
    .error-message {
        color: var(--danger);
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: block;
        line-height: 1.4;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .input-error {
        border-color: var(--danger) !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
    }

    @media (max-width: 480px) {
        .form-actions {
            flex-direction: column;
        }
    }

    /* Buttons */
    .btn {
        padding: 1rem 2rem;
        border-radius: 1rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        font-size: 0.95rem;
        font-family: inherit;
        min-width: 120px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: white;
        box-shadow: 0 4px 15px rgba(109, 40, 217, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(109, 40, 217, 0.4);
    }

    .btn-secondary {
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
        box-shadow: 0 2px 8px var(--shadow);
    }

    .btn-secondary:hover {
        background: var(--primary-pale);
        border-color: var(--primary-light);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px var(--shadow);
    }

    /* Helper Text */
    .helper-text {
        color: var(--text-light);
        font-size: 0.8rem;
        margin-top: 0.5rem;
        line-height: 1.4;
    }

    .helper-text.info {
        background: var(--primary-pale);
        border: 1px solid var(--primary-light);
        color: var(--primary);
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        margin-top: 1rem;
    }

    /* Price Input Container */
    .price-container {
    position: relative;
    width: 100%;
    }

    .price-prefix {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        font-weight: 700; 
        z-index: 20; 
        pointer-events: none;
        background: transparent;
        padding: 0 0.25rem;
    }

    .price-prefix.primary {
        color: var(--text);
    }

    .price-input {
        padding-left: 3rem !important;
        width: 100%;
    }

    /* Success Alert */
    .alert-success {
        background: var(--secondary-pale);
        border: 1px solid var(--secondary-light);
        color: var(--secondary);
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        gap: 1rem;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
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

    .form-group {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
    }

    /* Staggered animations */
    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.2s; }
    .form-group:nth-child(3) { animation-delay: 0.3s; }
    .form-group:nth-child(4) { animation-delay: 0.4s; }
    .form-group:nth-child(5) { animation-delay: 0.5s; }
    .form-group:nth-child(6) { animation-delay: 0.6s; }
    .form-actions { animation-delay: 0.7s; }

    /* Character Counter */
    .char-counter {
        text-align: right;
        font-size: 0.8rem;
        color: var(--text-light);
        margin-top: 0.5rem;
    }

    .char-counter.warning {
        color: var(--warning);
    }

    .char-counter.danger {
        color: var(--danger);
    }

    /* Loading State */
    .btn-loading {
        position: relative;
        color: transparent !important;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
</style>

<div class="edit-product-content">
    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert-success animate-fade-in">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <div class="form-card">
        <!-- Form Header -->
        <div class="form-header animate-fade-in">
            <h1 class="form-title">
                <i class="fas fa-edit"></i>
                Edit Produk
            </h1>
            <p class="form-subtitle">
                Perbarui informasi produk yang sudah ada
            </p>
        </div>

        <form method="POST" action="{{ route('products.update', $product) }}" id="productForm">
            @csrf 
            @method('PUT')

            <div class="form-grid">
                <!-- SKU -->
                <div class="form-group">
                    <label for="sku" class="form-label">
                        <i class="fas fa-barcode"></i>
                        SKU Produk
                    </label>
                    <input type="text" 
                           id="sku" 
                           name="sku" 
                           class="form-input @error('sku') input-error @enderror" 
                           value="{{ old('sku', $product->sku) }}"
                           placeholder="Masukkan kode SKU produk">
                    @error('sku')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Kode unik untuk identifikasi produk (opsional)
                    </div>
                </div>

                <!-- Nama Produk -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-tag"></i>
                        Nama Produk
                        <span class="required">*</span>
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           class="form-input @error('name') input-error @enderror" 
                           value="{{ old('name', $product->name) }}"
                           placeholder="Masukkan nama produk"
                           required>
                    @error('name')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Stock -->
                <div class="form-group">
                    <label for="stock" class="form-label">
                        <i class="fas fa-boxes"></i>
                        Jumlah Stok
                    </label>
                    <input type="number" 
                           id="stock" 
                           name="stock" 
                           class="form-input @error('stock') input-error @enderror" 
                           value="{{ old('stock', $product->stock) }}"
                           min="0"
                           placeholder="0">
                    @error('stock')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Jumlah stok yang tersedia
                    </div>
                    <div class="helper-text info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Fitur Otomatis:</strong> Jika dikosongkan, sistem akan otomatis set stok = 0
                    </div>
                </div>

                <!-- Price -->
                <div class="form-group price-group">
                    <label for="price" class="form-label">
                        <i class="fas fa-money-bill-wave"></i>
                        Harga Satuan
                        <span class="required">*</span>
                    </label>
                    <div class="price-container">
                        <span class="price-prefix primary">Rp</span>
                        <input type="number" 
                            id="price" 
                            name="price" 
                            class="form-input price-input @error('price') input-error @enderror" 
                            value="{{ old('price', $product->price) }}"
                            min="0"
                            step="0.01"
                            placeholder="0"
                            required>
                    </div>
                    @error('price')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Harga per unit produk
                    </div>
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category" class="form-label">
                        <i class="fas fa-folder"></i>
                        Kategori
                    </label>
                    <input type="text" 
                           id="category" 
                           name="category" 
                           class="form-input @error('category') input-error @enderror" 
                           value="{{ old('category', $product->category) }}"
                           placeholder="Masukkan kategori produk">
                    @error('category')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Kategori produk (default: Uncategorized)
                    </div>
                </div>

                <!-- Min Stock -->
                <div class="form-group">
                    <label for="min_stock" class="form-label">
                        <i class="fas fa-exclamation-triangle"></i>
                        Stok Minimum
                    </label>
                    <input type="number" 
                           id="min_stock" 
                           name="min_stock" 
                           class="form-input @error('min_stock') input-error @enderror" 
                           value="{{ old('min_stock', $product->min_stock) }}"
                           min="0"
                           placeholder="5">
                    @error('min_stock')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Batas minimum stok sebelum sistem memberi peringatan (default: 5)
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group full-width">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left"></i>
                        Deskripsi Produk
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        class="form-input @error('description') input-error @enderror" 
                        placeholder="Masukkan deskripsi produk (opsional)"
                        rows="4">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <span class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </span>
                    @enderror
                    <div class="helper-text">
                        Deskripsi detail tentang produk (maksimal 500 karakter)
                    </div>
                    <div class="char-counter" id="charCounter">
                        <span id="charCount">0</span>/500 karakter
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions animate-fade-in">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i>
                    Perbarui Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('productForm');
        const submitBtn = document.getElementById('submitBtn');
        const priceInput = document.getElementById('price');
        const stockInput = document.getElementById('stock');
        const descriptionTextarea = document.getElementById('description');
        const charCounter = document.getElementById('charCounter');
        const charCount = document.getElementById('charCount');

        // Auto-set stock to 0 if empty on form submission
        form?.addEventListener('submit', function(e) {
            if (!stockInput.value.trim()) {
                stockInput.value = 0;
            }

            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.disabled = true;
            
            // Revert after 5 seconds if form doesn't submit (fallback)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 5000);
        });

        // Format price input on blur
        priceInput?.addEventListener('blur', function() {
            const value = parseFloat(this.value);
            if (!isNaN(value)) {
                this.value = value.toFixed(2);
            }
        });

        // Stock input helper
        stockInput?.addEventListener('input', function() {
            if (this.value === '') {
                this.style.borderColor = 'var(--border)';
            } else {
                this.style.borderColor = 'var(--primary)';
            }
        });

        // Character counter for description
        if (descriptionTextarea && charCount && charCounter) {
            descriptionTextarea.addEventListener('input', function() {
                const currentLength = this.value.length;
                charCount.textContent = currentLength;
                
                if (currentLength > 450 && currentLength <= 500) {
                    charCounter.className = 'char-counter warning';
                } else if (currentLength > 500) {
                    charCounter.className = 'char-counter danger';
                } else {
                    charCounter.className = 'char-counter';
                }
            });

            // Initialize counter
            const initialLength = descriptionTextarea.value.length;
            charCount.textContent = initialLength;
            if (initialLength > 450) {
                charCounter.className = 'char-counter warning';
            }
        }

        // Auto-focus first input field
        const firstInput = document.querySelector('.form-input');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 400);
        }

        // Real-time validation
        const inputs = document.querySelectorAll('.form-input[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('input-error');
                } else {
                    this.classList.remove('input-error');
                }
            });
        });

        // Price formatting helper
        priceInput?.addEventListener('input', function() {
            // Remove any non-numeric characters except decimal point
            this.value = this.value.replace(/[^\d.]/g, '');
            
            // Ensure only one decimal point
            const decimalCount = (this.value.match(/\./g) || []).length;
            if (decimalCount > 1) {
                this.value = this.value.slice(0, -1);
            }
        });
    });

    // Loading animation
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</script>
@endsection