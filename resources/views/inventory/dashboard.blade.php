<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventory - FirstFCI</title>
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
            margin-bottom: 1.5rem;
        }

        .welcome-section h1 {
            color: #065f46;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #64748b;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid;
        }

        .stat-card.teal { border-left-color: #14b8a6; }
        .stat-card.blue { border-left-color: #3b82f6; }
        .stat-card.amber { border-left-color: #f59e0b; }
        .stat-card.purple { border-left-color: #8b5cf6; }
        .stat-card.green { border-left-color: #10b981; }
        .stat-card.red { border-left-color: #ef4444; }

        .stat-card .label {
            color: #64748b;
            font-size: 0.8rem;
            margin-bottom: 0.3rem;
        }

        .stat-card .value {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1e293b;
        }

        /* Notifications */
        .notifications {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .notifications-header {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #92400e;
            margin-bottom: 0.8rem;
        }

        .notifications-header svg {
            width: 20px;
            height: 20px;
            fill: #f59e0b;
        }

        .notification-item {
            background: white;
            padding: 0.6rem 1rem;
            border-radius: 8px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #78350f;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .notification-item:last-child {
            margin-bottom: 0;
        }

        .notification-item svg {
            width: 16px;
            height: 16px;
            fill: #d97706;
            flex-shrink: 0;
        }

        /* Dashboard Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Section */
        .section {
            background: white;
            border-radius: 12px;
            padding: 1.2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 0.8rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .section-title {
            color: #065f46;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title svg {
            width: 20px;
            height: 20px;
            fill: #065f46;
        }

        /* Table */
        .table-container {
            max-height: 350px;
            overflow-y: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .table th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-align: left;
            padding: 0.7rem;
            border-bottom: 2px solid #e5e7eb;
            position: sticky;
            top: 0;
        }

        .table td {
            padding: 0.7rem;
            border-bottom: 1px solid #f1f5f9;
            color: #374151;
        }

        .table tr:hover td {
            background: #f8fafc;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.6rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.pending { background: #fef3c7; color: #d97706; }
        .badge.released { background: #dbeafe; color: #2563eb; }
        .badge.completed { background: #dcfce7; color: #16a34a; }
        .badge.draft { background: #e5e7eb; color: #6b7280; }
        .badge.sent { background: #dbeafe; color: #2563eb; }
        .badge.received { background: #dcfce7; color: #16a34a; }

        .badge.fulfilled { background: #dcfce7; color: #16a34a; }
        .badge.partial { background: #fef3c7; color: #d97706; }
        .badge.unfulfilled { background: #fee2e2; color: #dc2626; }

        /* Action Buttons */
        .btn-action {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-decoration: none;
        }

        .btn-complete {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #86efac;
        }

        .btn-complete:hover {
            background: #bbf7d0;
            border-color: #22c55e;
        }

        /* Material Progress */
        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e5e7eb;
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-bar .progress {
            height: 100%;
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .progress-bar .progress.green { background: #10b981; }
        .progress-bar .progress.yellow { background: #f59e0b; }
        .progress-bar .progress.red { background: #ef4444; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #94a3b8;
        }

        .empty-state svg {
            width: 50px;
            height: 50px;
            fill: #cbd5e1;
            margin-bottom: 0.8rem;
        }

        /* Full Width Section */
        .full-width {
            grid-column: 1 / -1;
        }

        /* Create Transfer Button */
        .btn-create-transfer {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(6, 95, 70, 0.3);
        }

        .btn-create-transfer:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            box-shadow: 0 4px 12px rgba(6, 95, 70, 0.4);
            transform: translateY(-1px);
        }

        /* Success/Error Messages */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }

        /* Add Stock Button */
        .btn-add-stock {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            border: none;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(59, 130, 246, 0.3);
            white-space: nowrap;
        }

        .btn-add-stock:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
            transform: translateY(-1px);
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .modal-header h3 {
            color: #065f46;
            font-size: 1.2rem;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #64748b;
            line-height: 1;
        }

        .modal-close:hover {
            color: #374151;
        }

        .modal-form .form-group {
            margin-bottom: 1rem;
        }

        .modal-form label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .modal-form select,
        .modal-form input {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .modal-form select:focus,
        .modal-form input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .modal-buttons {
            display: flex;
            gap: 0.8rem;
            margin-top: 1.5rem;
        }

        .modal-buttons .btn {
            flex: 1;
            padding: 0.7rem 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .modal-buttons .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
            border: 1px solid #e5e7eb;
        }

        .modal-buttons .btn-cancel:hover {
            background: #e2e8f0;
        }

        .modal-buttons .btn-submit {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border: none;
        }

        .modal-buttons .btn-submit:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/></svg>
            FirstFCI - Inventory
        </div>
        <div class="navbar-user">
            <div class="user-info">
                <div class="name">{{ Auth::user()->username }}</div>
                <div class="role">Inventory</div>
            </div>
            <a href="{{ url('/logout') }}" class="btn-logout"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Logout
            </a>
            <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="welcome-section">
            <h1>Dashboard Inventory</h1>
            <p>Kelola pengiriman material ke produksi</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
        @endif

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card teal">
                <div class="label">Total Produk</div>
                <div class="value">{{ $stats['total_products'] }}</div>
            </div>
            <div class="stat-card blue">
                <div class="label">Total Stok</div>
                <div class="value">{{ number_format($stats['total_stock']) }}</div>
            </div>
            <div class="stat-card amber">
                <div class="label">Stok Menipis</div>
                <div class="value">{{ $stats['low_stock'] }}</div>
            </div>
            <div class="stat-card purple">
                <div class="label">WO Pending</div>
                <div class="value">{{ $stats['pending_workorders'] }}</div>
            </div>
            <div class="stat-card green">
                <div class="label">Transfer</div>
                <div class="value">{{ $stats['total_transfers'] }}</div>
            </div>
            <div class="stat-card red">
                <div class="label">Item Kurang</div>
                <div class="value">{{ $stats['unfulfilled_items'] }}</div>
            </div>
        </div>

        <!-- Notifications -->
        @if(count($notifications) > 0)
        <div class="notifications">
            <div class="notifications-header">
                <svg viewBox="0 0 24 24"><path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/></svg>
                Notifikasi - Material Belum Terpenuhi ({{ count($notifications) }})
            </div>
            @foreach(array_slice($notifications, 0, 5) as $notif)
            <div class="notification-item">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                {{ $notif['message'] }}
            </div>
            @endforeach
            @if(count($notifications) > 5)
            <div style="text-align: center; padding: 0.5rem; color: #92400e; font-size: 0.85rem;">
                +{{ count($notifications) - 5 }} notifikasi lainnya
            </div>
            @endif
        </div>
        @endif

        <div class="dashboard-grid">
            <!-- Work Orders from Production -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                        Daftar Work Order
                    </h2>
                </div>
                
                @if($workorders->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Lot Number</th>
                                <th>Produk</th>
                                <th>Formula</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($workorders as $wo)
                            <tr>
                                <td><strong>{{ $wo->lot_number ?? 'LOT-' . $wo->id }}</strong></td>
                                <td>{{ $wo->endProduct->name ?? '-' }}</td>
                                <td>{{ $wo->formula->version ?? '-' }}</td>
                                <td>
                                    @if($wo->result)
                                        <span class="badge completed">Selesai</span>
                                        @elseif(isset($wo->transfers) && $wo->transfers->count() > 0)
                                            <span class="badge sent">Dikirim</span>
                                        @elseif($wo->release)
                                            <span class="badge released">Dalam Proses</span>
                                        @else
                                            <span class="badge pending">Menunggu</span>
                                        @endif
                                </td>
                                <td>
                                    @if(!$wo->result && isset($wo->transfers) && $wo->transfers->count() > 0)
                                        <form action="{{ route('inventory.workorder.complete', $wo->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tandai work order ini sebagai selesai?');">
                                            @csrf
                                            <button type="submit" class="btn-action btn-complete" title="Tandai Selesai">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                                                </svg>
                                                Selesai
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
                    <p>Belum ada work order</p>
                </div>
                @endif
            </div>

            <!-- Material Requirements Summary -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/></svg>
                        Ringkasan Kebutuhan Material
                    </h2>
                </div>
                
                @if($materialRequirements->count() > 0)
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Material</th>
                                <th>Dibutuhkan</th>
                                <th>Dikirim</th>
                                <th>Sisa</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($materialRequirements as $mat)
                            @php
                                $percentage = $mat['total_requested'] > 0 ? min(100, ($mat['total_sent'] / $mat['total_requested']) * 100) : 0;
                                $progressClass = $percentage >= 100 ? 'green' : ($percentage >= 50 ? 'yellow' : 'red');
                            @endphp
                            <tr>
                                <td>{{ $mat['product']->name ?? 'Unknown' }}</td>
                                <td>{{ number_format($mat['total_requested']) }}</td>
                                <td>{{ number_format($mat['total_sent']) }}</td>
                                <td>
                                    @if($mat['remaining'] <= 0)
                                        <span class="badge fulfilled">Terpenuhi</span>
                                    @else
                                        <span class="badge unfulfilled">{{ number_format($mat['remaining']) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="progress-bar">
                                        <div class="progress {{ $progressClass }}" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2z"/></svg>
                    <p>Tidak ada kebutuhan material aktif</p>
                </div>
                @endif
            </div>

            <!-- Warehouse Transfers (Full Width) -->
            <div class="section full-width">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                        Dokumen Pengiriman Barang
                    </h2>
                    <a href="{{ route('inventory.transfer.create') }}" class="btn-create-transfer">
                        <svg viewBox="0 0 24 24" width="16" height="16"><path fill="currentColor" d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                        Buat Pengiriman
                    </a>
                </div>
                
                @if($transfers->count() > 0)
                <div class="table-container" style="max-height: 400px;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Referensi</th>
                                <th>Tanggal</th>
                                <th>Work Order</th>
                                <th>Dari</th>
                                <th>Ke</th>
                                <th>Total Item</th>
                                <th>Detail Barang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transfers as $transfer)
                            <tr>
                                <td><strong>{{ $transfer->reference ?? 'TRF-' . $transfer->id }}</strong></td>
                                <td>{{ $transfer->date ? $transfer->date->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $transfer->workorder->lot_number ?? '-' }}</td>
                                <td>{{ $transfer->fromRack->name ?? 'Rak #' . $transfer->from_rack_id }}</td>
                                <td>{{ $transfer->toRack->name ?? 'Rak #' . $transfer->to_rack_id }}</td>
                                <td>{{ $transfer->items->sum('sent_qty') }} unit</td>
                                <td>
                                    @if($transfer->items->count() > 0)
                                        <div style="font-size: 0.8rem; color: #64748b;">
                                            @foreach($transfer->items->take(2) as $item)
                                                <div>• {{ $item->product->name ?? 'Unknown' }}: {{ $item->sent_qty }}</div>
                                            @endforeach
                                            @if($transfer->items->count() > 2)
                                                <div>+{{ $transfer->items->count() - 2 }} item lainnya</div>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #94a3b8;">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M12 4l-1.41 1.41L16.17 11H4v2h12.17l-5.58 5.59L12 20l8-8z"/></svg>
                    <p>Belum ada dokumen pengiriman</p>
                </div>
                @endif
            </div>

            <!-- Stock Information -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2zm-5 12H9v-2h6v2zm5-7H4V4h16v3z"/></svg>
                        Stok Barang Gudang
                    </h2>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <input type="text" class="search-input" id="stockSearch" placeholder="Cari produk..." onkeyup="filterStockTable()" style="padding: 0.5rem 1rem; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 0.85rem;">
                        <button type="button" onclick="openAddStockModal()" class="btn-add-stock">
                            <svg viewBox="0 0 24 24" width="16" height="16"><path fill="currentColor" d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                            Tambah Stok
                        </button>
                    </div>
                </div>
                
                @if($products->count() > 0)
                <div class="table-container" style="max-height: 350px;">
                    <table class="table" id="stockTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Stok Aktual</th>
                                <th>Stok Reserve</th>
                                <th>Tersedia</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $index => $product)
                            @php
                                $available = ($product->actual_stock ?? 0) - ($product->reserve_stock ?? 0);
                                $stock = $product->actual_stock ?? 0;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $product->name }}</td>
                                <td>{{ number_format($stock) }}</td>
                                <td>{{ number_format($product->reserve_stock ?? 0) }}</td>
                                <td><strong>{{ number_format($available) }}</strong></td>
                                <td>
                                    @if($stock >= 500)
                                        <span class="badge fulfilled">Cukup</span>
                                    @elseif($stock >= 100)
                                        <span class="badge partial">Sedang</span>
                                    @else
                                        <span class="badge unfulfilled">Menipis</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2z"/></svg>
                    <p>Belum ada produk dalam sistem</p>
                </div>
                @endif
            </div>

            <!-- Transfer History -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">
                        <svg viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                        Riwayat Pergerakan Stok (Transfer)
                    </h2>
                </div>
                
                @if($transferHistory->count() > 0)
                <div class="table-container" style="max-height: 350px;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Rak Tujuan</th>
                                <th>Tipe</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transferHistory as $history)
                            <tr>
                                <td>{{ $history->created_at ? $history->created_at->format('d/m/Y H:i') : '-' }}</td>
                                <td>{{ $history->product->name ?? 'Unknown' }}</td>
                                <td>
                                    <strong style="color: {{ $history->quantity < 0 ? '#dc2626' : '#16a34a' }}">
                                        {{ $history->quantity < 0 ? '' : '+' }}{{ number_format($history->quantity) }}
                                    </strong>
                                </td>
                                <td>{{ $history->rack->name ?? 'Rak #' . $history->rack_id }}</td>
                                <td><span class="badge sent">TRANSFER</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9z"/></svg>
                    <p>Belum ada riwayat transfer</p>
                </div>
                @endif
            </div>
        </div>

        <script>
            function filterStockTable() {
                const input = document.getElementById('stockSearch');
                const filter = input.value.toLowerCase();
                const table = document.getElementById('stockTable');
                const rows = table.getElementsByTagName('tr');

                for (let i = 1; i < rows.length; i++) {
                    const nameCell = rows[i].getElementsByTagName('td')[1];
                    if (nameCell) {
                        const name = nameCell.textContent || nameCell.innerText;
                        rows[i].style.display = name.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
                    }
                }
            }

            // Modal functions
            function openAddStockModal() {
                document.getElementById('addStockModal').classList.add('active');
            }

            function closeAddStockModal() {
                document.getElementById('addStockModal').classList.remove('active');
            }

            // Close modal when clicking outside
            document.addEventListener('DOMContentLoaded', function() {
                const modal = document.getElementById('addStockModal');
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeAddStockModal();
                    }
                });
            });
        </script>

        <!-- Add Stock Modal -->
        <div id="addStockModal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Tambah Stok Bahan Baku</h3>
                    <button type="button" class="modal-close" onclick="closeAddStockModal()">&times;</button>
                </div>
                <form action="{{ route('inventory.stock.add') }}" method="POST" class="modal-form">
                    @csrf
                    <div class="form-group">
                        <label for="product_id">Pilih Bahan Baku *</label>
                        <select name="product_id" id="product_id" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (Stok: {{ number_format($product->actual_stock ?? 0) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Jumlah yang Ditambahkan *</label>
                        <input type="number" name="quantity" id="quantity" min="1" placeholder="Masukkan jumlah" required>
                    </div>
                    <div class="form-group">
                        <label for="notes">Catatan (Opsional)</label>
                        <input type="text" name="notes" id="notes" placeholder="Contoh: Pembelian dari supplier A">
                    </div>
                    <div class="modal-buttons">
                        <button type="button" class="btn btn-cancel" onclick="closeAddStockModal()">Batal</button>
                        <button type="submit" class="btn btn-submit">Tambah Stok</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
