@extends('templates.layoutApp')

@section('title', 'Users | ZieMarket')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Users</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Users</li>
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
                            data-bs-target="#createUserModal">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                            Add User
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
                                    placeholder="Search users…" autocomplete="off" />
                            </div>
                        </div>

                        <div id="user-table" aria-label="users"></div>
                        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                    </div>

                    <div class="card-footer text-body-secondary small">
                        Master Data &mdash; Users
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('users.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    @include('templates.crud-helpers')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userBaseUrl = @json(url('users'));
            const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));
            const editForm = document.getElementById('editUserForm');

            const table = new Tabulator('#user-table', {
                ajaxURL: @json(route('users.api')),
                layout: 'fitColumns',
                pagination: true,
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                placeholder: 'No users found.',
                columns: [
                    { title: 'ID', field: 'id', width: 70, headerSort: true },
                    {
                        title: 'Name',
                        field: 'name',
                        minWidth: 160,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Email',
                        field: 'email',
                        minWidth: 200,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Email Status',
                        field: 'email_verified_at',
                        width: 130,
                        hozAlign: 'center',
                        formatter: (cell) => cell.getValue()
                            ? '<span class="badge text-bg-success">Verified</span>'
                            : '<span class="badge text-bg-secondary">Unverified</span>',
                    },
                    {
                        title: 'Joined',
                        field: 'created_at',
                        width: 140,
                        formatter: (cell) => {
                            const val = cell.getValue();
                            if (!val) {
                                return '-';
                            }
                            return new Date(val).toLocaleDateString('id-ID', {
                                year: 'numeric',
                                month: 'short',
                                day: 'numeric',
                            });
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
                                editForm.action = `${userBaseUrl}/${rowData.id}`;
                                document.getElementById('edit_user_name').value = rowData.name ?? '';
                                document.getElementById('edit_user_email').value = rowData.email ?? '';
                                document.getElementById('edit_user_password').value = '';
                                document.getElementById('edit_user_password_confirmation').value = '';
                                editModal.show();
                            }

                            if (e.target.closest('.btn-delete')) {
                                MasterData.deleteRecord({
                                    url: `${userBaseUrl}/${rowData.id}`,
                                    label: `user "${rowData.name}"`,
                                    table,
                                });
                            }
                        },
                    },
                ],
            });

            MasterData.bindTabulatorTools(table, 'user-table', 'table-filter', 'users');
        });
    </script>
@endpush
