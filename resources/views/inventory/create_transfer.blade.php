<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Pengiriman Barang - FirstFCI</title>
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
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .navbar-brand svg {
            width: 32px;
            height: 32px;
            fill: white;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .main-content {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            color: #065f46;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #64748b;
        }

        /* Form Layout */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 1024px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .section.full-width {
            grid-column: 1 / -1;
        }

        .section-title {
            color: #065f46;
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title svg {
            width: 20px;
            height: 20px;
            fill: #065f46;
        }

        /* Work Order Selection */
        .workorder-list {
            max-height: 400px;
            overflow-y: auto;
        }

        .workorder-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .workorder-item:hover {
            border-color: #065f46;
            background: #f0fdf4;
        }

        .workorder-item.selected {
            border-color: #065f46;
            background: #dcfce7;
        }

        .workorder-item input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: #065f46;
            cursor: pointer;
        }

        .workorder-info {
            flex: 1;
        }

        .workorder-info .lot {
            font-weight: 600;
            color: #1e293b;
            font-size: 1rem;
        }

        .workorder-info .product {
            color: #64748b;
            font-size: 0.9rem;
        }

        .workorder-info .materials {
            margin-top: 0.5rem;
            font-size: 0.8rem;
            color: #94a3b8;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s ease;
        }

        .form-group select:focus,
        .form-group input:focus {
            outline: none;
            border-color: #065f46;
            box-shadow: 0 0 0 3px rgba(6, 95, 70, 0.1);
        }

        /* Items Table */
        .items-table-container {
            max-height: 400px;
            overflow-y: auto;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .items-table th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-align: left;
            padding: 0.8rem;
            border-bottom: 2px solid #e5e7eb;
            position: sticky;
            top: 0;
        }

        .items-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #f1f5f9;
            color: #374151;
        }

        .items-table tr:hover td {
            background: #f8fafc;
        }

        .items-table input[type="number"] {
            width: 100px;
            padding: 0.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            text-align: right;
        }

        .items-table input[type="number"]:focus {
            outline: none;
            border-color: #065f46;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.fulfilled { background: #dcfce7; color: #16a34a; }
        .badge.partial { background: #fef3c7; color: #d97706; }
        .badge.unfulfilled { background: #fee2e2; color: #dc2626; }
        .badge.stock-ok { background: #dbeafe; color: #2563eb; }
        .badge.stock-low { background: #fee2e2; color: #dc2626; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }

        .empty-state svg {
            width: 60px;
            height: 60px;
            fill: #cbd5e1;
            margin-bottom: 1rem;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: white;
            border: none;
            box-shadow: 0 2px 8px rgba(6, 95, 70, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            box-shadow: 0 4px 12px rgba(6, 95, 70, 0.4);
            transform: translateY(-1px);
        }

        .btn-primary:disabled {
            background: #94a3b8;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-secondary {
            background: white;
            color: #64748b;
            border: 1px solid #e5e7eb;
        }

        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* Alert */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }

        .alert-error ul {
            margin-left: 1.5rem;
            margin-top: 0.5rem;
        }

        /* Summary Box */
        .summary-box {
            background: #f8fafc;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-item .label {
            color: #64748b;
        }

        .summary-item .value {
            font-weight: 600;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/></svg>
            FirstFCI - Buat Pengiriman
        </div>
        <a href="{{ route('inventory.dashboard') }}" class="btn-back">
            <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg>
            Kembali
        </a>
    </nav>

    <main class="main-content">
        <div class="page-header">
            <h1>Buat Pengiriman Barang</h1>
            <p>Kirim material dari gudang inventory ke gudang produksi berdasarkan work order</p>
        </div>

        @if($errors->any())
        <div class="alert alert-error">
            <strong>Terdapat kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('inventory.transfer.store') }}" method="POST" id="transferForm">
            @csrf
            
            <div class="form-grid">
                <!-- Left Column: Work Order Selection -->
                <div class="section">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        Pilih Work Order
                    </h2>
                    
                    @if($workorders->count() > 0)
                    <div class="workorder-list">
                        @foreach($workorders as $wo)
                        @php
                            $totalRequested = $wo->items->sum('requested_qty');
                            $totalSent = $wo->items->sum(function($item) {
                                return $item->transferItems->sum('sent_qty');
                            });
                            $remaining = $totalRequested - $totalSent;
                        @endphp
                        <label class="workorder-item" data-workorder-id="{{ $wo->id }}">
                            <input type="checkbox" name="workorder_ids[]" value="{{ $wo->id }}" 
                                   onchange="toggleWorkorder(this, {{ $wo->id }})">
                            <div class="workorder-info">
                                <div class="lot">{{ $wo->lot_number ?? 'LOT-' . $wo->id }}</div>
                                <div class="product">{{ $wo->endProduct->name ?? 'Produk tidak diketahui' }}</div>
                                <div class="materials">
                                    {{ $wo->items->count() }} material • 
                                    Butuh: {{ number_format($totalRequested) }} • 
                                    Terkirim: {{ number_format($totalSent) }}
                                    @if($remaining > 0)
                                        • <span style="color: #d97706;">Kurang: {{ number_format($remaining) }}</span>
                                    @else
                                        • <span style="color: #16a34a;">Lengkap</span>
                                    @endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                        <p>Tidak ada work order yang perlu dikirim</p>
                    </div>
                    @endif
                </div>

                <!-- Right Column: Rack Selection -->
                <div class="section">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2z"/></svg>
                        Informasi Pengiriman
                    </h2>
                    
                    <div class="form-group">
                        <label for="from_rack_id">Rak Asal (Gudang Inventory) *</label>
                        <select name="from_rack_id" id="from_rack_id" required>
                            <option value="">-- Pilih Rak Asal --</option>
                            @foreach($racks as $rack)
                            <option value="{{ $rack->id }}" {{ old('from_rack_id') == $rack->id ? 'selected' : '' }}>
                                {{ $rack->name ?? 'Rak #' . $rack->id }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="to_rack_id">Rak Tujuan (Gudang Produksi) *</label>
                        <select name="to_rack_id" id="to_rack_id" required>
                            <option value="">-- Pilih Rak Tujuan --</option>
                            @foreach($racks as $rack)
                            <option value="{{ $rack->id }}" {{ old('to_rack_id') == $rack->id ? 'selected' : '' }}>
                                {{ $rack->name ?? 'Rak #' . $rack->id }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="summary-box" id="selectionSummary" style="display: none;">
                        <div class="summary-item">
                            <span class="label">Work Order Dipilih</span>
                            <span class="value" id="selectedWoCount">0</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Total Material</span>
                            <span class="value" id="totalMaterials">0</span>
                        </div>
                        <div class="summary-item">
                            <span class="label">Total Akan Dikirim</span>
                            <span class="value" id="totalToSend">0</span>
                        </div>
                    </div>
                </div>

                <!-- Full Width: Items to Send -->
                <div class="section full-width">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                        Daftar Barang yang Akan Dikirim
                    </h2>

                    <div id="itemsContainer">
                        <div class="empty-state" id="noItemsMessage">
                            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                            <p>Pilih work order terlebih dahulu untuk melihat daftar material</p>
                        </div>

                        <div class="items-table-container" id="itemsTableContainer" style="display: none;">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th>Material</th>
                                        <th>Diminta</th>
                                        <th>Sudah Terkirim</th>
                                        <th>Sisa</th>
                                        <th>Stok Tersedia</th>
                                        <th>Qty Kirim</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="itemsTableBody">
                                    <!-- Items will be populated by JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <a href="{{ route('inventory.dashboard') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                    <svg viewBox="0 0 24 24" width="18" height="18"><path fill="currentColor" d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                    Kirim Barang
                </button>
            </div>
        </form>
    </main>

    <script>
        // Store selected workorders and their items
        let selectedWorkorders = new Set();
        let allItems = {}; // key: product_id, value: item data (aggregated)

        function toggleWorkorder(checkbox, workorderId) {
            const item = checkbox.closest('.workorder-item');
            
            if (checkbox.checked) {
                selectedWorkorders.add(workorderId);
                item.classList.add('selected');
                loadWorkorderItems(workorderId);
            } else {
                selectedWorkorders.delete(workorderId);
                item.classList.remove('selected');
                removeWorkorderItems(workorderId);
            }
            
            updateUI();
        }

        async function loadWorkorderItems(workorderId) {
            try {
                const response = await fetch(`/inventory/workorder/${workorderId}/items`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                // Add items to our tracking object
                data.items.forEach(item => {
                    const key = item.product_id;
                    if (allItems[key]) {
                        // Aggregate quantities
                        allItems[key].requested_qty += item.requested_qty;
                        allItems[key].total_sent += item.total_sent;
                        allItems[key].remaining += item.remaining;
                        allItems[key].workorder_ids.push(workorderId);
                        allItems[key].workorder_item_ids.push(item.id);
                    } else {
                        allItems[key] = {
                            ...item,
                            sent_qty: item.remaining > 0 ? Math.min(item.remaining, item.stock) : 0,
                            workorder_ids: [workorderId],
                            workorder_item_ids: [item.id]
                        };
                    }
                });
                
                renderItemsTable();
            } catch (error) {
                console.error('Error loading workorder items:', error);
            }
        }

        function removeWorkorderItems(workorderId) {
            // Recalculate items - remove this workorder's contribution
            // For simplicity, we rebuild the entire items list
            rebuildItemsList();
        }

        async function rebuildItemsList() {
            allItems = {};
            
            for (const workorderId of selectedWorkorders) {
                try {
                    const response = await fetch(`/inventory/workorder/${workorderId}/items`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const data = await response.json();
                    
                    data.items.forEach(item => {
                        const key = item.product_id;
                        if (allItems[key]) {
                            allItems[key].requested_qty += item.requested_qty;
                            allItems[key].total_sent += item.total_sent;
                            allItems[key].remaining += item.remaining;
                            allItems[key].workorder_ids.push(workorderId);
                            allItems[key].workorder_item_ids.push(item.id);
                        } else {
                            allItems[key] = {
                                ...item,
                                sent_qty: item.remaining > 0 ? Math.min(item.remaining, item.stock) : 0,
                                workorder_ids: [workorderId],
                                workorder_item_ids: [item.id]
                            };
                        }
                    });
                } catch (error) {
                    console.error('Error rebuilding items:', error);
                }
            }
            
            renderItemsTable();
        }

        function renderItemsTable() {
            const tbody = document.getElementById('itemsTableBody');
            const container = document.getElementById('itemsTableContainer');
            const noItemsMessage = document.getElementById('noItemsMessage');
            
            const itemsArray = Object.values(allItems);
            
            if (itemsArray.length === 0) {
                container.style.display = 'none';
                noItemsMessage.style.display = 'block';
                return;
            }
            
            container.style.display = 'block';
            noItemsMessage.style.display = 'none';
            
            tbody.innerHTML = itemsArray.map((item, index) => {
                const statusClass = item.remaining <= 0 ? 'fulfilled' : (item.total_sent > 0 ? 'partial' : 'unfulfilled');
                const statusText = item.remaining <= 0 ? 'Lengkap' : (item.total_sent > 0 ? 'Sebagian' : 'Belum');
                const stockClass = item.stock >= item.remaining ? 'stock-ok' : 'stock-low';
                
                return `
                    <tr>
                        <td>
                            <strong>${item.product_name}</strong>
                            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                            <input type="hidden" name="items[${index}][workorder_item_id]" value="${item.workorder_item_ids[0]}">
                        </td>
                        <td>${numberFormat(item.requested_qty)}</td>
                        <td>${numberFormat(item.total_sent)}</td>
                        <td>
                            <span class="badge ${statusClass}">${numberFormat(item.remaining)}</span>
                        </td>
                        <td>
                            <span class="badge ${stockClass}">${numberFormat(item.stock)}</span>
                        </td>
                        <td>
                            <input type="number" 
                                   name="items[${index}][sent_qty]" 
                                   value="${item.sent_qty}"
                                   min="0"
                                   max="${item.stock}"
                                   onchange="updateItemQty(${item.product_id}, this.value)"
                                   oninput="updateItemQty(${item.product_id}, this.value)">
                        </td>
                        <td><span class="badge ${statusClass}">${statusText}</span></td>
                    </tr>
                `;
            }).join('');
            
            updateSummary();
        }

        function updateItemQty(productId, value) {
            if (allItems[productId]) {
                allItems[productId].sent_qty = parseFloat(value) || 0;
            }
            updateSummary();
        }

        function updateUI() {
            const summary = document.getElementById('selectionSummary');
            const submitBtn = document.getElementById('submitBtn');
            
            if (selectedWorkorders.size > 0) {
                summary.style.display = 'block';
                submitBtn.disabled = false;
            } else {
                summary.style.display = 'none';
                submitBtn.disabled = true;
            }
            
            document.getElementById('selectedWoCount').textContent = selectedWorkorders.size;
            updateSummary();
        }

        function updateSummary() {
            const items = Object.values(allItems);
            const totalMaterials = items.length;
            const totalToSend = items.reduce((sum, item) => sum + (item.sent_qty || 0), 0);
            
            document.getElementById('totalMaterials').textContent = totalMaterials;
            document.getElementById('totalToSend').textContent = numberFormat(totalToSend);
        }

        function numberFormat(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }

        // Form validation
        document.getElementById('transferForm').addEventListener('submit', function(e) {
            const fromRack = document.getElementById('from_rack_id').value;
            const toRack = document.getElementById('to_rack_id').value;
            
            if (!fromRack || !toRack) {
                e.preventDefault();
                alert('Silakan pilih rak asal dan rak tujuan');
                return;
            }
            
            if (fromRack === toRack) {
                e.preventDefault();
                alert('Rak asal dan rak tujuan tidak boleh sama');
                return;
            }
            
            if (selectedWorkorders.size === 0) {
                e.preventDefault();
                alert('Silakan pilih minimal satu work order');
                return;
            }
            
            const items = Object.values(allItems);
            const hasItems = items.some(item => item.sent_qty > 0);
            
            if (!hasItems) {
                e.preventDefault();
                alert('Silakan masukkan jumlah barang yang akan dikirim');
                return;
            }
        });
    </script>
</body>
</html>
