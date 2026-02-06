<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Produksi - FirstFCI</title>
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

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-info {
            color: white;
            text-align: right;
        }

        .user-info .name {
            font-weight: 600;
            font-size: 1rem;
        }

        .user-info .role {
            font-size: 0.8rem;
            opacity: 0.8;
            text-transform: uppercase;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .main-content {
            padding: 2rem;
            max-width: 1600px;
            margin: 0 auto;
        }

        .welcome-section {
            margin-bottom: 2rem;
        }

        .welcome-section h1 {
            color: #1e3a5f;
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #64748b;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.yellow { border-left-color: #f59e0b; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.purple { border-left-color: #8b5cf6; }

        .stat-card .label {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 0.5rem;
        }

        .stat-card .value {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Button Primary */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
            color: white;
            padding: 0.7rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 58, 95, 0.3);
        }

        /* Button Delete */
        .btn-delete {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: #fecaca;
            transform: scale(1.1);
        }

        /* Button Release */
        .btn-release {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #dbeafe;
            color: #2563eb;
            border: 1px solid #93c5fd;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-release:hover {
            background: #bfdbfe;
            border-color: #60a5fa;
        }

        /* Section */
        .section {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .section-title {
            color: #1e3a5f;
            font-size: 1.2rem;
            font-weight: 600;
        }

        /* Workorder Card */
        .workorder-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .workorder-card {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .workorder-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .workorder-info {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .lot-number {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e3a5f;
        }

        .product-name {
            color: #64748b;
            font-size: 0.9rem;
        }

        .formula-badge {
            background: #e0e7ff;
            color: #4338ca;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-badges {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-badge.pending {
            background: #fef3c7;
            color: #d97706;
        }

        .status-badge.released {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-badge.completed {
            background: #dcfce7;
            color: #16a34a;
        }

        .workorder-body {
            padding: 1.5rem;
        }

        /* Material Table */
        .material-section {
            margin-bottom: 1.5rem;
        }

        .material-section:last-child {
            margin-bottom: 0;
        }

        .material-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .material-title svg {
            width: 18px;
            height: 18px;
            fill: #6b7280;
        }

        .material-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .material-table th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-align: left;
            padding: 0.8rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .material-table td {
            padding: 0.8rem;
            border-bottom: 1px solid #f1f5f9;
            color: #374151;
        }

        .material-table tr:hover td {
            background: #f8fafc;
        }

        .qty-cell {
            font-weight: 600;
        }

        .qty-positive {
            color: #16a34a;
        }

        .qty-negative {
            color: #dc2626;
        }

        .qty-neutral {
            color: #64748b;
        }

        .note-cell {
            color: #64748b;
            font-style: italic;
            font-size: 0.85rem;
        }

        /* Transfer History */
        .history-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            max-height: 400px;
            overflow-y: auto;
        }

        .history-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .history-item:hover {
            background: #f1f5f9;
        }

        .history-icon {
            width: 40px;
            height: 40px;
            background: #dbeafe;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .history-icon svg {
            width: 20px;
            height: 20px;
            fill: #2563eb;
        }

        .history-details {
            flex: 1;
        }

        .history-product {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.2rem;
        }

        .history-meta {
            font-size: 0.85rem;
            color: #64748b;
        }

        .history-qty {
            font-size: 1.1rem;
            font-weight: 700;
            color: #10b981;
        }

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

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .workorder-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .material-table {
                font-size: 0.8rem;
            }
        }

        /* Grid Layout for main content */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 1.5rem;
        }

        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <x-produksi-navbar active="dashboard" />

    <main class="main-content">
        <div class="welcome-section">
            <h1>Dashboard Produksi</h1>
            <p>Pantau dan kelola work order produksi Anda</p>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="label">Total Work Order</div>
                <div class="value">{{ $stats['total_workorders'] }}</div>
            </div>
            <div class="stat-card yellow">
                <div class="label">Menunggu</div>
                <div class="value">{{ $stats['pending'] }}</div>
            </div>
            <div class="stat-card purple">
                <div class="label">Dalam Proses</div>
                <div class="value">{{ $stats['in_progress'] }}</div>
            </div>
            <div class="stat-card green">
                <div class="label">Selesai</div>
                <div class="value">{{ $stats['completed'] }}</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <!-- Work Orders Section -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Daftar Work Order</h2>
                    <a href="{{ route('produksi.workorder.create') }}" class="btn-primary">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                        Buat Workorder
                    </a>
                </div>

                @if($workorders->count() > 0)
                <div class="workorder-list">
                    @foreach($workorders as $wo)
                    <div class="workorder-card">
                        <div class="workorder-header">
                            <div class="workorder-info">
                                <div class="lot-number">{{ $wo->lot_number ?? 'LOT-' . $wo->id }}</div>
                                <div class="product-name">
                                    Produk: {{ $wo->endProduct->name ?? 'Tidak ada produk' }}
                                </div>
                                @if($wo->formula)
                                <span class="formula-badge">Formula: {{ $wo->formula->version }}</span>
                                @endif
                            </div>
                            <div class="status-badges">
                                @if($wo->result)
                                    <span class="status-badge completed">Selesai</span>
                                @elseif($wo->release)
                                    <span class="status-badge released">Dirilis</span>
                                @else
                                    <span class="status-badge pending">Menunggu</span>
                                    <form action="{{ route('produksi.workorder.release', $wo->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn-release" title="Release Work Order">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                                <path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/>
                                            </svg>
                                            Release
                                        </button>
                                    </form>
                                    <form action="{{ route('produksi.workorder.delete', $wo->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Work Order ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" title="Hapus Work Order">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                                <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div class="workorder-body">
                            <!-- Material Requirements -->
                            <div class="material-section">
                                <div class="material-title">
                                    <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                                    Kebutuhan Material
                                </div>
                                @if($wo->items->count() > 0)
                                <table class="material-table">
                                    <thead>
                                        <tr>
                                            <th>Material</th>
                                            <th>Diminta</th>
                                            <th>Dikirim</th>
                                            <th>Selisih</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($wo->items as $item)
                                        @php
                                            $totalSent = $item->transferItems->sum('sent_qty');
                                            $diff = $totalSent - $item->requested_qty;
                                        @endphp
                                        <tr>
                                            <td>{{ $item->product->name ?? 'Unknown' }}</td>
                                            <td class="qty-cell">{{ number_format($item->requested_qty) }}</td>
                                            <td class="qty-cell">{{ number_format($totalSent) }}</td>
                                            <td class="qty-cell {{ $diff > 0 ? 'qty-positive' : ($diff < 0 ? 'qty-negative' : 'qty-neutral') }}">
                                                {{ $diff > 0 ? '+' : '' }}{{ number_format($diff) }}
                                            </td>
                                            <td class="note-cell">{{ $item->note ?? '-' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @else
                                <p style="color: #94a3b8; font-style: italic;">Tidak ada item material</p>
                                @endif
                            </div>

                            <!-- Transfers for this WO -->
                            @if($wo->transfers->count() > 0)
                            <div class="material-section">
                                <div class="material-title">
                                    <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                                    Pengiriman dari Gudang
                                </div>
                                <table class="material-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Referensi</th>
                                            <th>Dari</th>
                                            <th>Ke</th>
                                            <th>Total Item</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($wo->transfers as $transfer)
                                        <tr>
                                            <td>{{ $transfer->date ? $transfer->date->format('d/m/Y H:i') : '-' }}</td>
                                            <td>{{ $transfer->reference ?? '-' }}</td>
                                            <td>{{ $transfer->fromRack->name ?? 'Rak #' . $transfer->from_rack_id }}</td>
                                            <td>{{ $transfer->toRack->name ?? 'Rak #' . $transfer->to_rack_id }}</td>
                                            <td>{{ $transfer->items->sum('sent_qty') }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endif

                            <!-- Release & Result Info -->
                            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                                @if($wo->release)
                                <div style="background: #dbeafe; padding: 0.8rem 1rem; border-radius: 8px; flex: 1; min-width: 200px;">
                                    <div style="font-size: 0.8rem; color: #1e40af; font-weight: 600;">DIRILIS</div>
                                    <div style="color: #1e3a8a;">{{ $wo->release->date ? $wo->release->date->format('d M Y, H:i') : '-' }}</div>
                                </div>
                                @endif
                                @if($wo->result)
                                <div style="background: #dcfce7; padding: 0.8rem 1rem; border-radius: 8px; flex: 1; min-width: 200px;">
                                    <div style="font-size: 0.8rem; color: #15803d; font-weight: 600;">SELESAI PRODUKSI</div>
                                    <div style="color: #166534;">{{ $wo->result->date ? $wo->result->date->format('d M Y, H:i') : '-' }}</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    <p>Belum ada work order</p>
                </div>
                @endif
            </div>

            <!-- Transfer History Sidebar -->
            <div>
                <div class="section">
                    <div class="section-header">
                        <h2 class="section-title">Riwayat Transfer</h2>
                    </div>

                    @if($transferHistory->count() > 0)
                    <div class="history-list">
                        @foreach($transferHistory as $history)
                        <div class="history-item">
                            <div class="history-icon">
                                <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                            </div>
                            <div class="history-details">
                                <div class="history-product">{{ $history->product->name ?? 'Unknown' }}</div>
                                <div class="history-meta">
                                    {{ $history->rack->name ?? 'Rak #' . $history->rack_id }}
                                    • {{ $history->created_at ? $history->created_at->format('d/m/Y H:i') : '-' }}
                                </div>
                            </div>
                            <div class="history-qty">+{{ number_format($history->quantity) }}</div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="empty-state">
                        <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                        <p>Belum ada riwayat transfer</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html>
