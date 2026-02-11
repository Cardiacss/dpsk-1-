@extends('ADMIN.layouts.main')

@section('title', 'Iuran Peserta')

<div class="mb-3 text-muted">
    Kepesertaan > <span class="text-primary fw-semibold">Iuran Peserta</span>
</div>

@section('breadcrumb')
    <p class="text-muted" style="font-size: 14px;">
        <a href="/home" style="text-decoration:none; color:#555;">Home</a> /
        <a href="/iuranpesertaadmin" style="text-decoration:none; color:#2994A4;">Iuran Peserta</a>
    </p>
@endsection

@section('artikel')

    <!-- Tombol Riwayat -->
    <a href="{{ route('admin.riwayatiuran') }}" class="btn btn-success mb-3">
        Riwayat Iuran & Tunggakan
    </a>

    <!-- Form Pencarian -->
    <form action="{{ route('admin.iuranpeserta') }}" method="GET" class="mb-3 d-flex align-items-center">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control mr-2"
               placeholder="Silahkan Masukan Kode/Nama Mitra">

        <button class="btn" style="background-color:#2994A4; color:white; min-width:100px;">
            Cari
        </button>
    </form>

    <!-- Tabel -->
    <div class="table-responsive shadow rounded bg-white">
        <table class="table table-borderless table-hover mb-0">
            <thead class="table-dark">
    <tr>
        <th class="text-center">No</th>
        <th class="text-center">No Unit</th>
        <th>Mitra</th>
        <th class="text-center">Action</th>
    </tr>
</thead>

            <tbody>
    @forelse ($mitras as $index => $m)
        <tr>
            {{-- Nomor urut 1,2,3 --}}
            <td class="text-center">
                {{ ($mitras->currentPage() - 1) * $mitras->perPage() + $index + 1 }}
            </td>

            {{-- Nomor Unit (Romawi dari database) --}}
            <td class="text-center">
                {{ $m->idunit }}
            </td>

            {{-- Nama Mitra --}}
            <td>{{ $m->nama_um }}</td>

            {{-- Action --}}
            <td class="text-center">
                <a href="{{ url('/bukamitraadmin/' . $m->idunit) }}"
                   class="btn btn-success btn-sm">
                    📂 Buka
                </a>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center text-muted py-4">
                Tidak ada data mitra.
            </td>
        </tr>
    @endforelse
</tbody>
        </table>

        <!-- Pagination -->
        <div class="mt-3 px-3">
            {{ $mitras->links('pagination::bootstrap-5') }}
        </div>
    </div>

@endsection
