@extends('layouts.app')

@section('content')
    <div id="main">
        <div class="page-heading">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Pemilahan Sampah</h3>
                        <p class="text-subtitle text-muted">Daftar Pemilahan Sampah</p>
                    </div>
                    <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Pemilahan Sampah</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="card">
                    <div class="card-header">
                        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">Tambah
                            Data</button>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="table1">
                            <thead>
                                <tr>
                                    <th class="text-center">No</th>
                                    <th class="text-center">Jenis Sampah</th>
                                    <th class="text-center">Kategori</th>
                                    <th class="text-center">Jumlah Sampah</th>
                                    <th class="text-center">Tanggal</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pemilahanSampah as $item)
                                    <tr class="text-center">
                                        <td class="p-3">{{ $loop->iteration }}</td>
                                        <td>{{ $item->jenisSampah->nama }}</td>
                                        <td>{{ $item->kategori }}</td>
                                        <td>{{ $item->jumlah_sampah }} KG</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-M-Y') }}</td>
                                        <td class="text-center">
                                            <!-- Tombol Edit -->
                                            <button class="btn btn-warning me-1" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $item->id }}">
                                                <i class="fas fa-edit"></i> <!-- Edit Icon -->
                                            </button>

                                            <!-- Tombol Hapus -->
                                            <form id="deleteForm-{{ $item->id }}"
                                                action="{{ route('pemilahan-sampah.destroy', $item->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger"
                                                    onclick="confirmDelete({{ $item->id }})">
                                                    <i class="fas fa-trash-alt"></i> <!-- Trash Icon -->
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal fade text-left" id="createModal" tabindex="-1" aria-labelledby="createModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="createModalLabel">Tambah Pemilahan Sampah</h4>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x"></i>
                                </button>
                            </div>
                            <form action="{{ route('pemilahan-sampah.store') }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="jenis_sampah_id" class="form-label">Jenis Sampah</label>
                                        <select name="jenis_sampah_id" id="jenis_sampah_id" class="form-control" required>
                                            @foreach ($jenisSampah as $jenis)
                                                <option value="{{ $jenis->id }}">{{ $jenis->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="kategori" class="form-label">Kategori</label>
                                        <div id="kategoriFields">
                                            <input type="text" class="form-control mb-2" name="kategori[]" required>
                                        </div>
                                        <button type="button" id="addKategori"
                                            class="btn btn-sm btn-info mt-2">Tambah</button>
                                    </div>

                                    <div class="mb-3">
                                        <label for="jumlah_sampah" class="form-label">Jumlah Sampah</label>
                                        <input type="number" class="form-control" id="jumlah_sampah" name="jumlah_sampah"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="tanggal" class="form-label">Tanggal</label>
                                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                        <i class="bx bx-x d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Batal</span>
                                    </button>
                                    <button type="submit" class="btn btn-success ml-1">
                                        <i class="bx bx-check d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Simpan</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                @foreach ($pemilahanSampah as $item)
                    <div class="modal fade text-left" id="editModal{{ $item->id }}" tabindex="-1"
                        aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="editModalLabel{{ $item->id }}">Edit
                                        Pemilahan Sampah</h4>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-feather="x"></i>
                                    </button>
                                </div>
                                <form action="{{ route('pemilahan-sampah.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label for="jenis_sampah_id" class="form-label">Jenis Sampah</label>
                                            <select name="jenis_sampah_id" id="jenis_sampah_id" class="form-control"
                                                required>
                                                @foreach ($jenisSampah as $jenis)
                                                    <option value="{{ $jenis->id }}"
                                                        {{ $item->jenis_sampah_id == $jenis->id ? 'selected' : '' }}>
                                                        {{ $jenis->nama }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="kategori" class="form-label">Kategori</label>
                                            <div id="editKategoriFields{{ $item->id }}">
                                                @foreach (explode(',', $item->kategori) as $kategori)
                                                    <div class="mb-1" id="editKategoriDiv{{ $loop->index }}">
                                                        <div class="input-group mb-2">
                                                            <!-- Input field -->
                                                            <input type="text" class="form-control" name="kategori[]"
                                                                value="{{ $kategori }}" required>

                                                            <!-- Remove button -->
                                                            <button type="button" class="btn btn-danger"
                                                                onclick="removeCategory({{ $loop->index }})">Hapus</button>
                                                        </div>
                                                    </div>
                                                @endforeach

                                            </div>
                                            <button type="button" id="addEditKategori{{ $item->id }}"
                                                class="btn btn-sm btn-info mt-2">Tambah</button>
                                        </div>

                                        <div class="mb-3">
                                            <label for="jumlah_sampah" class="form-label">Jumlah Sampah</label>
                                            <input type="number" class="form-control" id="jumlah_sampah"
                                                name="jumlah_sampah" value="{{ $item->jumlah_sampah }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="tanggal" class="form-label">tanggal</label>
                                            <input type="date" class="form-control" id="tanggal" name="tanggal"
                                                value="{{ $item->tanggal }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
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
        // Tambahkan kategori baru pada modal create

        document.getElementById('addKategori').addEventListener('click', function() {
            var newDiv = document.createElement('div');
            newDiv.className = 'input-group mb-2';

            var newInput = document.createElement('input');
            newInput.type = 'text';
            newInput.className = 'form-control';
            newInput.name = 'kategori[]';
            newDiv.appendChild(newInput);

            var removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'btn btn-danger';
            removeButton.textContent = 'Hapus';
            removeButton.addEventListener('click', function() {
                newDiv.remove();
            });

            newDiv.appendChild(removeButton);
            document.getElementById('kategoriFields').appendChild(newDiv);
        });



        function removeCategory(index) {
            var categoryDiv = document.getElementById('editKategoriDiv' + index);
            categoryDiv.remove();
        }

        @foreach ($pemilahanSampah as $item)
            document.getElementById('addEditKategori{{ $item->id }}').addEventListener('click', function() {
                var newDiv = document.createElement('div');
                newDiv.className = 'input-group mb-2';

                var newInput = document.createElement('input');
                newInput.type = 'text';
                newInput.className = 'form-control';
                newInput.name = 'kategori[]';
                newDiv.appendChild(newInput);

                var removeButton = document.createElement('button');
                removeButton.type = 'button';
                removeButton.className = 'btn btn-danger';
                removeButton.textContent = 'Hapus';
                removeButton.addEventListener('click', function() {
                    newDiv.remove();
                });

                newDiv.appendChild(removeButton);
                document.getElementById('editKategoriFields{{ $item->id }}').appendChild(newDiv);
            });
        @endforeach
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Edit Modal Submit
            document.querySelectorAll('form[action^="{{ route('pemilahan-sampah.update', '') }}"]').forEach(
                form => {
                    form.addEventListener('submit', function(e) {
                        e.preventDefault(); // Mencegah submit otomatis

                        // SweetAlert konfirmasi
                        Swal.fire({
                            title: 'Konfirmasi',
                            text: 'Apakah Anda yakin ingin memperbarui data ini?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, Simpan!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                this.submit(); // Submit form jika konfirmasi diterima
                            }
                        });
                    });
                });
        });

        function confirmDelete(id) {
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
                    document.getElementById(`deleteForm-${id}`).submit(); // Kirim form jika konfirmasi
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Tangkap flash message dari Laravel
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
    <script></script>
@endsection
