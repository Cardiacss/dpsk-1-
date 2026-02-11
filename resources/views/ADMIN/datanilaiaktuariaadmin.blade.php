    @extends('ADMIN.layouts.main')

    @section('title', 'Nilai Aktuaria')

    @section('breadcrumb')
        <p class="text-muted" style="font-size: 14px;">
            <a href="{{ route('admin.menu') }}" style="text-decoration:none; color:#555;">Home</a> /
            <a href="{{ route('nilaiaktuariaadmin') }}" style="text-decoration:none; color:#555;">Nilai Aktuaria</a> /
            <a href="/datanilaiaktuariaadmin" style="text-decoration:none; color:#2994A4;">
                Data Nilai Aktuaria
            </a>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        </p>
    @endsection


    @section('artikel')
        <!-- Tombol Tambah Nilai Aktuaria -->
        <div class="mb-3">
            <a href="{{ route('nilaiaktuaria.create', ['idunit' => $mitra->idunit]) }}" class="btn"
                style="background-color:#2994A4; color:white;">
                + Tambah Nilai Aktuaria
            </a>
        </div>
        

        <!-- Search -->
        <div class="mb-3">
            <form method="GET" action="{{ route('nilaiaktuariaadmin') }}" class="d-flex w-100">
                <input type="text" name="search" placeholder="Masukkan data peserta yang ingin dicari"
                    value="{{ request('search') }}" class="form-control" style="margin-right:8px;">
                <button type="submit" class="btn" style="background-color:#2994A4; color:white; padding:0.5rem 1rem;"
                    title="Filter">
                    Filter
                </button>
            </form>
        </div>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#uploadExcelModal">
        📥 Upload Excel
    </button>
    <!-- Modal Upload Excel -->
    <div class="modal fade" id="uploadExcelModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('nilaiaktuaria.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="idunit" value="{{ $mitra->idunit }}">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Upload Nilai Aktuaria (Excel)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">File Excel (.xlsx)</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>

                        <small class="text-muted">
                            Format kolom: thnaktuaria, ip, ipk, blnberlaku, thnberlaku, nilaitambahan
                        </small>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-success">Upload</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Tahun Berlaku</th>
            <th>Mulai Berlaku</th> <!-- BARU -->
            <th>Nama Mitra</th>
            <th>Ip</th>
            <th>Ipk</th>
            <th>Iuran Normal</th>
            <th>Action</th>
        </tr>
    </thead>
                <tbody>
    @forelse ($nilaiAktuarias as $index => $item)
    <tr>
        <td>{{ $index + 1 }}</td>

        <!-- Tahun Berlaku -->
        <td>{{ $item->thnberlaku }}</td>

        <!-- Mulai Berlaku (Bulan Tahun) -->
        <td>
            {{ \Carbon\Carbon::create()
                ->locale('id')
                ->month($item->blnberlaku)
                ->translatedFormat('F') }}
            {{ $item->thnberlaku }}
        </td>

        <td>{{ $mitra->nama_um ?? 'Tidak Diketahui' }}</td>
        <td>{{ $item->ip }}</td>
        <td>{{ $item->ipk }}</td>
        <td>{{ $item->nilaitambahan ?? '-' }}</td>

        <td>
            <div class="d-flex justify-content-center">
                <a href="{{ route('nilaiaktuaria.edit', $item->idaktuaria) }}"
                class="btn btn-warning btn-sm mr-2">Edit</a>

                <form action="{{ route('nilaiaktuaria.destroy', $item->idaktuaria) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" class="text-muted" style="height:100px;">
            Belum ada data tersedia
        </td>
    </tr>
    @endforelse
    </tbody>
            </table>
        </div>

    @endsection
