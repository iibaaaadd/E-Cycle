@extends('layouts.app')

@section('content')
    <div id="main">
        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Kolaborasi</h3>
                        <p class="text-subtitle text-muted">Daftar Pengajuan</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Kolaborasi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            <section class="section">
                <div class="col-12">
                    <div class="row">
                        <!-- Card Total Pendaftar -->
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card" onclick="filterDataTable('all')">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon purple">
                                                <i class="iconly-boldShow"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Pendaftar</h6>
                                            <h6 class="font-extrabold mb-0">{{ $totalCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card Belum Review -->
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card" onclick="filterDataTable('pending')">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon blue">
                                                <i class="iconly-boldProfile"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Belum Review</h6>
                                            <h6 class="font-extrabold mb-0">{{ $pendingCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card Total Diterima -->
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card" onclick="filterDataTable('accepted')">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon green">
                                                <i class="iconly-boldAdd-User"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Diterima</h6>
                                            <h6 class="font-extrabold mb-0">{{ $acceptedCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card Total Ditolak -->
                        <div class="col-6 col-lg-3 col-md-6">
                            <div class="card" onclick="filterDataTable('rejected')">
                                <div class="card-body px-3 py-4-5">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="stats-icon red">
                                                <i class="iconly-boldBookmark"></i>
                                            </div>
                                        </div>
                                        <div class="col-md-8">
                                            <h6 class="text-muted font-semibold">Total Ditolak</h6>
                                            <h6 class="font-extrabold mb-0">{{ $rejectedCount }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="card">
                    <div class="card-header">
                        <h4>Data Pendaftar</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th class="text-center">Nama</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Email</th>
                                    <th class="text-center">Nama Acara</th>
                                    <th class="text-center">Seleksi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($kolaborasi as $item)
                                    <tr class="text-center" data-status="{{ $item->status }}">
                                        <td>{{ $item->nama_kolaborator }}</td>
                                        <td>
                                            @if ($item->status == 'accepted')
                                                <span class="badge bg-success">Accepted</span>
                                            @elseif ($item->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->nama_acara }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('kolaborasi.update', $item->id) }}" method="POST"
                                                style="display: flex; gap: 5px;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" name="status" value="accepted"
                                                    class="btn {{ $item->status == 'accepted' ? 'btn-success' : 'btn-outline-success' }}">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                                <button type="submit" name="status" value="rejected"
                                                    class="btn {{ $item->status == 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="{{ route('kolaborasi.destroy', $item->id) }}" method="POST"
                                                id="deleteForm-{{ $item->id }}"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger"
                                                    onclick="confirmDelete({{ $item->id }})">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <footer>
            <div class="footer clearfix mb-0 text-muted">
                <div class="float-start">
                    <p>2024 &copy; E-Cycle</p>
                </div>
            </div>
        </footer>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Konfirmasi Hapus (Delete)
            window.confirmDelete = function(id) {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`deleteForm-${id}`)
                            .submit(); // Kirim form jika konfirmasi diterima
                    }
                });
            };

            // Flash Message setelah Berhasil (Simpan, Hapus)
            @if (session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
    <script>
        function filterDataTable(status) {
            const rows = document.querySelectorAll('#table1 tbody tr');

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                if (status === 'all' || rowStatus === status) {
                    row.style.display = ''; // Tampilkan baris
                } else {
                    row.style.display = 'none'; // Sembunyikan baris
                }
            });
        }
    </script>
@endsection
