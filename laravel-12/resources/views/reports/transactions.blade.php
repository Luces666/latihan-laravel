@extends('templates.layoutApp')

@section('title', 'Reports - Transactions | ZieMarket')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Laporan Transaksi</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item">Reports</li>
                        <li class="breadcrumb-item active" aria-current="page">Transactions</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('templates.alerts')

        <!-- Summary Cards -->
        <div class="row g-3 mb-3">
            <div class="col-lg-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-primary shadow-sm">
                        <i class="bi bi-receipt"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Transaksi</span>
                        <span class="info-box-number" id="reportTotalTransactions">0</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-success shadow-sm">
                        <i class="bi bi-cash-stack"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pendapatan</span>
                        <span class="info-box-number" id="reportTotalRevenue">Rp 0</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-info shadow-sm">
                        <i class="bi bi-bag-check"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Item Terjual</span>
                        <span class="info-box-number" id="reportTotalItems">0</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="info-box mb-0">
                    <span class="info-box-icon text-bg-warning shadow-sm">
                        <i class="bi bi-percent"></i>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Diskon</span>
                        <span class="info-box-number" id="reportTotalDiscount">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter & Table Card -->
        <div class="card">
            <div class="card-header">
                <form id="reportFilterForm" class="row g-2 align-items-end">
                    <div class="col-md-2 col-6">
                        <label for="start_date" class="form-label small mb-1">Dari Tanggal</label>
                        <input type="date" id="start_date" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-2 col-6">
                        <label for="end_date" class="form-label small mb-1">Sampai Tanggal</label>
                        <input type="date" id="end_date" class="form-control form-control-sm" />
                    </div>
                    <div class="col-md-2 col-6">
                        <label for="filter_payment" class="form-label small mb-1">Pembayaran</label>
                        <select id="filter_payment" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="Cash">Cash</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-6">
                        <label for="filter_status" class="form-label small mb-1">Status</label>
                        <select id="filter_status" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                            Filter
                        </button>
                        <button type="button" id="resetFilterBtn" class="btn btn-outline-secondary btn-sm">
                            Reset
                        </button>
                        <a href="{{ route('orders.index') }}" class="btn btn-success btn-sm ms-auto">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                            Order Baru
                        </a>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-wrap gap-2">
                        <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                            Export CSV
                        </button>
                        <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                            Export JSON
                        </button>
                        <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-printer me-1" aria-hidden="true"></i>
                            Print
                        </button>
                    </div>
                    <div style="min-width: 240px;">
                        <input type="search" id="table-filter" class="form-control form-control-sm"
                            placeholder="Cari invoice / member…" autocomplete="off" />
                    </div>
                </div>

                <div id="report-table" aria-label="transactions report"></div>
                <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
            </div>

            <div class="card-footer text-body-secondary small">
                Reports &mdash; Transactions
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('transactions.receipt-modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    @include('templates.crud-helpers')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const reportApiUrl = @json(route('reports.transactions.api'));
            MasterData.bindPrintReceipt();

            const table = new Tabulator('#report-table', {
                layout: 'fitColumns',
                pagination: true,
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                placeholder: 'Tidak ada data transaksi.',
                columns: [
                    {
                        title: 'Invoice',
                        field: 'invoice_number',
                        minWidth: 165,
                        formatter: (cell) => `<code>${MasterData.escapeHtml(cell.getValue())}</code>`,
                    },
                    {
                        title: 'Tanggal',
                        field: 'ordered_at_label',
                        minWidth: 140,
                    },
                    {
                        title: 'Member',
                        field: 'member_name',
                        minWidth: 150,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Item',
                        field: 'items_count',
                        width: 80,
                        hozAlign: 'center',
                    },
                    {
                        title: 'Subtotal',
                        field: 'subtotal',
                        width: 130,
                        formatter: (cell) => MasterData.formatRupiah(cell.getValue()),
                    },
                    {
                        title: 'Diskon',
                        field: 'discount',
                        width: 115,
                        formatter: (cell) => MasterData.formatRupiah(cell.getValue()),
                    },
                    {
                        title: 'Total',
                        field: 'total',
                        width: 135,
                        formatter: (cell) => `<strong>${MasterData.formatRupiah(cell.getValue())}</strong>`,
                    },
                    {
                        title: 'Pembayaran',
                        field: 'payment_method',
                        width: 115,
                        hozAlign: 'center',
                        formatter: (cell) => `<span class="badge text-bg-light border">${MasterData.escapeHtml(cell.getValue())}</span>`,
                    },
                    {
                        title: 'Status',
                        field: 'status',
                        width: 110,
                        hozAlign: 'center',
                        formatter: (cell) => {
                            const value = cell.getValue();
                            const color = value === 'Completed' ? 'success' : 'secondary';
                            return `<span class="badge text-bg-${color}">${MasterData.escapeHtml(value)}</span>`;
                        },
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        width: 100,
                        hozAlign: 'center',
                        headerSort: false,
                        download: false,
                        formatter: () => `
                            <button type="button" class="btn btn-sm btn-outline-primary btn-detail">
                                <i class="bi bi-eye me-1"></i>Detail
                            </button>
                        `,
                        cellClick: (e, cell) => {
                            if (e.target.closest('.btn-detail')) {
                                MasterData.showReceipt(cell.getRow().getData());
                            }
                        },
                    },
                ],
            });

            MasterData.bindTabulatorTools(table, 'report-table', 'table-filter', 'laporan-transaksi');

            async function loadReport() {
                const params = new URLSearchParams();
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                const payment = document.getElementById('filter_payment').value;
                const status = document.getElementById('filter_status').value;

                if (startDate) params.set('start_date', startDate);
                if (endDate) params.set('end_date', endDate);
                if (payment) params.set('payment_method', payment);
                if (status) params.set('status', status);

                const url = params.toString() ? `${reportApiUrl}?${params.toString()}` : reportApiUrl;

                try {
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const payload = await response.json();

                    table.setData(payload.data || []);

                    const summary = payload.summary || {};
                    document.getElementById('reportTotalTransactions').textContent = new Intl.NumberFormat('id-ID').format(summary.total_transactions || 0);
                    document.getElementById('reportTotalRevenue').textContent = MasterData.formatRupiah(summary.total_revenue || 0);
                    document.getElementById('reportTotalItems').textContent = new Intl.NumberFormat('id-ID').format(summary.total_items_sold || 0);
                    document.getElementById('reportTotalDiscount').textContent = MasterData.formatRupiah(summary.total_discount || 0);
                } catch {
                    MasterData.showAlert('danger', 'Gagal memuat laporan transaksi.');
                }
            }

            document.getElementById('reportFilterForm').addEventListener('submit', (e) => {
                e.preventDefault();
                loadReport();
            });

            document.getElementById('resetFilterBtn').addEventListener('click', () => {
                document.getElementById('start_date').value = '';
                document.getElementById('end_date').value = '';
                document.getElementById('filter_payment').value = '';
                document.getElementById('filter_status').value = '';
                document.getElementById('table-filter').value = '';
                table.clearFilter();
                loadReport();
            });

            loadReport();
        });
    </script>
@endpush
