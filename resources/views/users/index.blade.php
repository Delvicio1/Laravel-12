@extends('templates.layoutApp')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css" crossorigin="anonymous" />
@endpush

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Data User</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item">Master Data</li>
                    <li class="breadcrumb-item active">Users</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 w-100">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createUserModal">
                                <i class="bi bi-plus-circle me-1"></i> Tambah User
                            </button>

                            <div class="input-group" style="width: 250px; max-width: 100%;">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" id="table-filter" class="form-control" placeholder="Cari user...">
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="d-flex gap-2 mb-3 flex-wrap">
                            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-csv me-1"></i> Export CSV
                            </button>
                            <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-json me-1"></i> Export JSON
                            </button>
                            <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer me-1"></i> Print
                            </button>
                        </div>

                        <div id="user-table"></div>
                        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                    </div>

                    <div class="card-footer text-muted">
                        User Management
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
<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deleteUser(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch("{{ url('users') }}/" + id, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    table.setData();
                })
                .catch(() => {
                    Swal.fire('Error', 'Gagal menghapus data!', 'error');
                });
            }
        });
    }

    let table;
    document.addEventListener('DOMContentLoaded', () => {
        table = new Tabulator('#user-table', {
            ajaxURL: "{{ route('users.api') }}",
            layout: 'fitColumns',
            filterMode: 'local',
            pagination: true,
            paginationMode: 'local',
            paginationElement: document.getElementById('table-pagination'),
            paginationSize: 10,
            paginationSizeSelector: [10, 25, 50, 100],
            movableColumns: true,
            columns: [
                { title: 'ID', field: 'id', width: 70, headerSort: true },
                { title: 'Nama User', field: 'name', headerSort: true },
                { title: 'Email', field: 'email' },
                {
                    title: 'Dibuat Pada',
                    field: 'created_at',
                    formatter: function(cell) {
                        const val = cell.getValue();
                        if (!val) return '-';
                        const d = new Date(val);
                        return isNaN(d) ? val : d.toLocaleDateString('id-ID');
                    }
                },
                {
                    title: 'Aksi',
                    field: 'id',
                    width: 140,
                    headerSort: false,
                    formatter: function(cell) {
                        const id = cell.getValue();
                        const editUrl = "{{ url('users') }}/" + id + "/edit";
                        return `
                            <a href="${editUrl}" class="btn btn-success btn-sm me-1" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteUser(${id})" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        `;
                    }
                }
            ]
        });

        table.on('renderComplete', () => {
            document.querySelectorAll('#table-pagination button').forEach(btn => {
                btn.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
            });
        });

        document.getElementById('table-filter').addEventListener('input', (e) => {
            const val = e.target.value;
            if (val) {
                table.setFilter([
                    [
                        { field: 'name', type: 'like', value: val },
                        { field: 'email', type: 'like', value: val }
                    ]
                ]);
            } else {
                table.clearFilter();
            }
        });

        document.getElementById('export-csv').addEventListener('click', () => {
            table.download('csv', 'users.csv');
        });

        document.getElementById('export-json').addEventListener('click', () => {
            table.download('json', 'users.json');
        });

        document.getElementById('print-table').addEventListener('click', () => {
            table.print(false, true);
        });
    });
</script>
@endpush
