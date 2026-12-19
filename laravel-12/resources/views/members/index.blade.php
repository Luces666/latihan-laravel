@extends('templates.layoutApp')

@section('title', 'Members | ZieMarket')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
        crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Members</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Master Data</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Members</li>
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
                            data-bs-target="#createMemberModal">
                            <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                            Add Member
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
                                    placeholder="Search members…" autocomplete="off" />
                            </div>
                        </div>

                        <div id="member-table" aria-label="members"></div>
                        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                    </div>

                    <div class="card-footer text-body-secondary small">
                        Master Data &mdash; Members
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modal')
    @include('members.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
        crossorigin="anonymous"></script>
    @include('templates.crud-helpers')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const memberBaseUrl = @json(url('members'));
            const editModal = new bootstrap.Modal(document.getElementById('editMemberModal'));
            const editForm = document.getElementById('editMemberForm');

            const table = new Tabulator('#member-table', {
                ajaxURL: @json(route('members.api')),
                layout: 'fitColumns',
                pagination: true,
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                placeholder: 'No members found.',
                columns: [
                    { title: 'ID', field: 'id', width: 70, headerSort: true },
                    {
                        title: 'Code',
                        field: 'member_code',
                        width: 120,
                        formatter: (cell) => `<code>${MasterData.escapeHtml(cell.getValue())}</code>`,
                    },
                    {
                        title: 'Name',
                        field: 'name',
                        minWidth: 160,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Phone',
                        field: 'phone',
                        width: 140,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue()),
                    },
                    {
                        title: 'Email',
                        field: 'email',
                        minWidth: 180,
                        formatter: (cell) => MasterData.escapeHtml(cell.getValue() || '-'),
                    },
                    {
                        title: 'Points',
                        field: 'points',
                        width: 90,
                        hozAlign: 'center',
                        formatter: (cell) => Number(cell.getValue() ?? 0),
                    },
                    {
                        title: 'Status',
                        field: 'status',
                        width: 105,
                        hozAlign: 'center',
                        formatter: (cell) => {
                            const value = cell.getValue();
                            const color = value === 'Active' ? 'success' : 'secondary';
                            return `<span class="badge text-bg-${color}">${MasterData.escapeHtml(value)}</span>`;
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
                                editForm.action = `${memberBaseUrl}/${rowData.id}`;
                                document.getElementById('edit_member_code').value = rowData.member_code ?? '';
                                document.getElementById('edit_member_name').value = rowData.name ?? '';
                                document.getElementById('edit_member_email').value = rowData.email ?? '';
                                document.getElementById('edit_member_phone').value = rowData.phone ?? '';
                                document.getElementById('edit_member_address').value = rowData.address ?? '';
                                document.getElementById('edit_member_points').value = rowData.points ?? 0;
                                document.getElementById('edit_member_status').value = rowData.status ?? 'Active';
                                editModal.show();
                            }

                            if (e.target.closest('.btn-delete')) {
                                MasterData.deleteRecord({
                                    url: `${memberBaseUrl}/${rowData.id}`,
                                    label: `member "${rowData.name}"`,
                                    table,
                                });
                            }
                        },
                    },
                ],
            });

            MasterData.bindTabulatorTools(table, 'member-table', 'table-filter', 'members');
        });
    </script>
@endpush
