<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Work Order - FirstFCI</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            text-decoration: none;
        }

        .navbar-brand svg {
            width: 32px;
            height: 32px;
            fill: white;
        }

        .main-content {
            padding: 2rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 10px;
            text-decoration: none;
            color: #1e3a5f;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            transform: translateX(-3px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .page-title {
            color: #1e3a5f;
            font-size: 1.8rem;
        }

        .form-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            color: #1e3a5f;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            color: #374151;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-group label .required {
            color: #dc2626;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-control:focus {
            outline: none;
            border-color: #1e3a5f;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(30, 58, 95, 0.1);
        }

        select.form-control {
            cursor: pointer;
        }

        /* Items Section */
        .items-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr auto;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            align-items: end;
        }

        .item-row .form-group {
            margin-bottom: 0;
        }

        .btn-remove-item {
            width: 40px;
            height: 40px;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .btn-remove-item:hover {
            background: #fecaca;
        }

        .btn-add-item {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.8rem 1.2rem;
            background: #ecfdf5;
            color: #059669;
            border: 2px dashed #10b981;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add-item:hover {
            background: #d1fae5;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e5e7eb;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 95, 0.3);
        }

        /* Error Message */
        .error-container {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .error-container ul {
            margin: 0;
            padding-left: 1.2rem;
            color: #dc2626;
        }

        @media (max-width: 768px) {
            .item-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <x-produksi-navbar active="dashboard" />

    <main class="main-content">
        <div class="page-header">
            <a href="{{ route('produksi.dashboard') }}" class="btn-back">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                </svg>
            </a>
            <h1 class="page-title">Buat Work Order</h1>
        </div>

        @if($errors->any())
        <div class="error-container">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('produksi.workorder.store') }}" method="POST" class="form-card">
            @csrf

            <div class="form-section">
                <h3 class="section-title">Informasi Work Order</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="lot_number">Nomor Lot <span class="required">*</span></label>
                        <input type="text" id="lot_number" name="lot_number" class="form-control" 
                               value="{{ $lotNumber }}" readonly style="background: #e5e7eb; cursor: not-allowed;">
                        <small style="color: #64748b; font-size: 0.8rem;">Nomor lot dibuat otomatis</small>
                    </div>
                    <div class="form-group">
                        <label for="end_products_id">Produk Akhir <span class="required">*</span></label>
                        <select id="end_products_id" name="end_products_id" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('end_products_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="formula_id">Formulasi</label>
                        <select id="formula_id" name="formula_id" class="form-control">
                            <option value="">-- Pilih Formula --</option>
                            @foreach($formulas as $formula)
                            <option value="{{ $formula->id }}" {{ old('formula_id') == $formula->id ? 'selected' : '' }}>
                                {{ $formula->version }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h3 class="section-title">Kebutuhan Material</h3>
                <div class="items-container" id="items-container">
                    <div class="item-row" data-index="0">
                        <div class="form-group">
                            <label>Material <span class="required">*</span></label>
                            <select name="items[0][product_id]" class="form-control" required>
                                <option value="">-- Pilih Material --</option>
                                @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Jumlah <span class="required">*</span></label>
                            <input type="number" name="items[0][requested_qty]" class="form-control" 
                                   min="1" placeholder="0" required>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <input type="text" name="items[0][note]" class="form-control" placeholder="Opsional">
                        </div>
                        <button type="button" class="btn-remove-item" onclick="removeItem(this)" style="visibility: hidden;">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                                <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                            </svg>
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-add-item" onclick="addItem()">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/>
                    </svg>
                    Tambah Material
                </button>
            </div>

            <div class="form-actions">
                <a href="{{ route('produksi.dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                    </svg>
                    Simpan Work Order
                </button>
            </div>
        </form>
    </main>

    <script>
        let itemIndex = 1;
        const products = @json($products);

        // Listen for formula selection change
        document.getElementById('formula_id').addEventListener('change', function() {
            const formulaId = this.value;
            if (!formulaId) return;

            // Ask user if they want to load formulation items
            if (confirm('Muat item dari formulasi yang dipilih? Item yang sudah ada akan diganti.')) {
                loadFormulationItems(formulaId);
            }
        });

        function loadFormulationItems(formulaId) {
            fetch(`/produksi/formulation/${formulaId}/items`)
                .then(response => response.json())
                .then(items => {
                    if (items.length === 0) {
                        alert('Formulasi ini tidak memiliki item.');
                        return;
                    }

                    // Clear existing items
                    const container = document.getElementById('items-container');
                    container.innerHTML = '';
                    itemIndex = 0;

                    // Add items from formulation
                    items.forEach((item, index) => {
                        addItemWithData(item.product_id, item.quantity, item.note || '');
                    });

                    updateRemoveButtons();
                })
                .catch(error => {
                    console.error('Error loading formulation items:', error);
                    alert('Gagal memuat item formulasi.');
                });
        }

        function addItemWithData(productId, quantity, note) {
            const container = document.getElementById('items-container');
            
            let options = '<option value="">-- Pilih Material --</option>';
            products.forEach(p => {
                const selected = p.id == productId ? 'selected' : '';
                options += `<option value="${p.id}" ${selected}>${p.name}</option>`;
            });

            const itemHtml = `
                <div class="item-row" data-index="${itemIndex}">
                    <div class="form-group">
                        <label>Material <span class="required">*</span></label>
                        <select name="items[${itemIndex}][product_id]" class="form-control" required>
                            ${options}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah <span class="required">*</span></label>
                        <input type="number" name="items[${itemIndex}][requested_qty]" class="form-control" 
                               min="1" value="${quantity}" required>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <input type="text" name="items[${itemIndex}][note]" class="form-control" 
                               value="${note}" placeholder="Opsional">
                    </div>
                    <button type="button" class="btn-remove-item" onclick="removeItem(this)">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', itemHtml);
            itemIndex++;
        }

        function addItem() {
            const container = document.getElementById('items-container');
            
            let options = '<option value="">-- Pilih Material --</option>';
            products.forEach(p => {
                options += `<option value="${p.id}">${p.name}</option>`;
            });

            const itemHtml = `
                <div class="item-row" data-index="${itemIndex}">
                    <div class="form-group">
                        <label>Material <span class="required">*</span></label>
                        <select name="items[${itemIndex}][product_id]" class="form-control" required>
                            ${options}
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah <span class="required">*</span></label>
                        <input type="number" name="items[${itemIndex}][requested_qty]" class="form-control" 
                               min="1" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label>Catatan</label>
                        <input type="text" name="items[${itemIndex}][note]" class="form-control" placeholder="Opsional">
                    </div>
                    <button type="button" class="btn-remove-item" onclick="removeItem(this)">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', itemHtml);
            itemIndex++;
            updateRemoveButtons();
        }

        function removeItem(button) {
            button.closest('.item-row').remove();
            updateRemoveButtons();
        }

        function updateRemoveButtons() {
            const items = document.querySelectorAll('.item-row');
            items.forEach((item, index) => {
                const btn = item.querySelector('.btn-remove-item');
                btn.style.visibility = items.length > 1 ? 'visible' : 'hidden';
            });
        }
    </script>
</body>
</html>
