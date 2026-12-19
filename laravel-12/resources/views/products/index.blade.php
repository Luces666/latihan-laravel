@extends('templates.layoutApp')

@section('title', 'Products | ZieMarket')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Products</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Products</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('templates.alerts')

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#createProductModal">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                            Add Product
                        </button>

                        <div class="card-tools ms-auto">
                            <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse"
                                aria-label="Collapse card">
                                <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-lte-toggle="card-remove"
                                aria-label="Remove card">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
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
                                    placeholder="Search products…" autocomplete="off" />
                            </div>
                        </div>

                        <div id="product-table" aria-label="products"></div>
                        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                    </div>

                    <div class="card-footer text-body-secondary small">
                        Master Data &mdash; Products
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('products.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    @include('templates.crud-helpers')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const productBaseUrl = @json(url('products'));
            const editModalEl = document.getElementById('editProductModal');
            const editModal = new bootstrap.Modal(editModalEl);
            const editForm = document.getElementById('editProductForm');
            const editImagePreview = document.getElementById('edit_image_preview');

            const table = new Tabulator('#product-table', {
                ajaxURL: @json(route('products.api')),
                layout: 'fitColumns',
                pagination: true,
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                placeholder: 'No products found.',
                columns: [
                    { title: 'ID', field: 'id', width: 70, headerSort: true },
                    {
                        title: 'Image',
                        field: 'image_url',
                        width: 85,
                        hozAlign: 'center',
                        headerSort: false,
                        download: false,
                        formatter: (cell) => {
                            const url = cell.getValue();
                            if (!url) {
                                return '<span class="text-body-secondary small"><i class="bi bi-image"></i></span>';
                            }
                            return `<img src="${MasterData.escapeHtml(url)}" alt="Product" class="rounded" style="width: 40px; height: 40px; object-fit: cover;" />`;
                        },
                    },
                    {
                        title: 'Product Name',
                        field: 'name',
                        minWidth: 160,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Category',
                        field: 'category_name',
                        minWidth: 130,
                        formatter: (cell) => {
                            const value = cell.getValue() || '-';
                            return value === '-'
                                ? '<span class="text-body-secondary">-</span>'
                                : `<span class="badge text-bg-info">${MasterData.escapeHtml(value)}</span>`;
                        },
                    },
                    {
                        title: 'Price',
                        field: 'price',
                        width: 140,
                        formatter: (cell) => MasterData.formatRupiah(cell.getValue()),
                    },
                    {
                        title: 'Stock',
                        field: 'stock',
                        width: 90,
                        hozAlign: 'center',
                        formatter: (cell) => {
                            const stock = Number(cell.getValue() ?? 0);
                            const color = stock === 0 ? 'danger' : (stock < 10 ? 'warning' : 'success');
                            return `<span class="badge text-bg-${color}">${stock}</span>`;
                        },
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        width: 160,
                        hozAlign: 'center',
                        headerSort: false,
                        download: false,
                        formatter: () => `
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-success btn-edit">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger btn-delete">
                                    <i class="bi bi-trash me-1"></i>Hapus
                                </button>
                            </div>
                        `,
                        cellClick: (e, cell) => {
                            const rowData = cell.getRow().getData();

                            if (e.target.closest('.btn-edit')) {
                                editForm.action = `${productBaseUrl}/${rowData.id}`;
                                document.getElementById('edit_name').value = rowData.name ?? '';
                                document.getElementById('edit_category_id').value = rowData.category_id ?? '';
                                document.getElementById('edit_price').value = rowData.price ?? 0;
                                document.getElementById('edit_stock').value = rowData.stock ?? 0;
                                document.getElementById('edit_description').value = rowData.description ?? '';
                                document.getElementById('edit_image').value = '';

                                if (rowData.image_url) {
                                    editImagePreview.src = rowData.image_url;
                                    editImagePreview.classList.remove('d-none');
                                } else {
                                    editImagePreview.src = '';
                                    editImagePreview.classList.add('d-none');
                                }

                                editModal.show();
                            }

                            if (e.target.closest('.btn-delete')) {
                                MasterData.deleteRecord({
                                    url: `${productBaseUrl}/${rowData.id}`,
                                    label: `product "${rowData.name}"`,
                                    table,
                                });
                            }
                        },
                    },
                ],
            });

            MasterData.bindTabulatorTools(table, 'product-table', 'table-filter', 'products');
        });
    </script>
@endpush
