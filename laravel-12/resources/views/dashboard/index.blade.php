@extends('templates.layoutApp')

@section('title', 'Dashboard | ZieMarket')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <!-- Quick Actions -->
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('orders.index') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-cart-plus me-1" aria-hidden="true"></i>
                Buat Order Baru
            </a>
            <a href="{{ route('reports.transactions') }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-clipboard-data me-1" aria-hidden="true"></i>
                Laporan Transaksi
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-box-seam me-1" aria-hidden="true"></i>
                Kelola Produk
            </a>
        </div>

        <!-- Primary KPI Boxes -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary mb-0">
                    <div class="inner">
                        <h3>{{ number_format($stats['total_products']) }}</h3>
                        <p class="mb-0">Total Products</p>
                        <small class="opacity-75">{{ number_format($stats['low_stock_count']) }} stok menipis</small>
                    </div>
                    <i class="small-box-icon bi bi-box-seam" aria-hidden="true"></i>
                    <a href="{{ route('products.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        Lihat Products <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-info mb-0">
                    <div class="inner">
                        <h3>{{ number_format($stats['total_members']) }}</h3>
                        <p class="mb-0">Total Members</p>
                        <small class="opacity-75">{{ number_format($stats['active_members']) }} member aktif</small>
                    </div>
                    <i class="small-box-icon bi bi-people" aria-hidden="true"></i>
                    <a href="{{ route('members.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        Lihat Members <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning mb-0">
                    <div class="inner">
                        <h3>{{ number_format($stats['total_orders']) }}</h3>
                        <p class="mb-0">Total Transaksi</p>
                        <small class="opacity-75">{{ number_format($stats['today_orders']) }} transaksi hari ini</small>
                    </div>
                    <i class="small-box-icon bi bi-receipt" aria-hidden="true"></i>
                    <a href="{{ route('reports.transactions') }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
                        Lihat Laporan <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success mb-0">
                    <div class="inner">
                        <h3>Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                        <p class="mb-0">Total Pendapatan</p>
                        <small class="opacity-75">Hari ini: Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</small>
                    </div>
                    <i class="small-box-icon bi bi-cash-stack" aria-hidden="true"></i>
                    <a href="{{ route('reports.transactions') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                        Detail Keuangan <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Secondary Info Boxes -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-secondary shadow-sm">
                        <i class="bi bi-tags"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Categories</span>
                        <span class="info-box-number">{{ number_format($stats['total_categories']) }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-dark shadow-sm">
                        <i class="bi bi-person-badge"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Users</span>
                        <span class="info-box-number">{{ number_format($stats['total_users']) }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-primary shadow-sm">
                        <i class="bi bi-bag-check"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Item Terjual</span>
                        <span class="info-box-number">{{ number_format($stats['total_items_sold']) }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-success shadow-sm">
                        <i class="bi bi-calendar-check"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Omzet Hari Ini</span>
                        <span class="info-box-number">Rp {{ number_format($stats['today_revenue'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tables Row -->
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h3 class="card-title mb-0">Transaksi Terbaru</h3>
                        <a href="{{ route('reports.transactions') }}" class="btn btn-sm btn-outline-primary">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Invoice</th>
                                        <th>Member</th>
                                        <th class="text-center">Item</th>
                                        <th class="text-end">Total</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($recentOrders as $order)
                                        <tr>
                                            <td><code>{{ $order->invoice_number }}</code></td>
                                            <td>{{ $order->member?->name ?? 'Walk-in / Umum' }}</td>
                                            <td class="text-center">{{ $order->items_count }}</td>
                                            <td class="text-end fw-semibold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                            <td><span class="badge text-bg-light border">{{ $order->payment_method }}</span></td>
                                            <td>
                                                <span class="badge text-bg-{{ $order->status === 'Completed' ? 'success' : 'secondary' }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="small text-body-secondary">{{ $order->ordered_at?->format('d M Y H:i') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-body-secondary py-4">
                                                Belum ada transaksi. <a href="{{ route('orders.index') }}">Buat order pertama</a>.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h3 class="card-title mb-0">Stok Menipis (&lt; 10)</h3>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                            Kelola
                        </a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Stok</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lowStockProducts as $product)
                                        <tr>
                                            <td>
                                                <div class="fw-medium">{{ $product->name }}</div>
                                                <small class="text-body-secondary">{{ $product->category?->name ?? '-' }}</small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge text-bg-{{ $product->stock === 0 ? 'danger' : 'warning' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-body-secondary py-4">
                                                Semua stok produk aman.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
