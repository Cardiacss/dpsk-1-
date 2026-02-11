<form action="{{ route('admin.otorisasi.store') }}" method="POST">
@csrf

<div id="otorisasi-wrapper">

    <div class="row otorisasi-row mb-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"><strong>Otorisasi</strong></div>
                <div class="card-body">

                    {{-- JABATAN --}}
<div class="form-group">
    <label>Jabatan</label>

    {{-- SELECT TANPA NAME --}}
    <select class="form-control jabatan-select" required>
        <option value="">-- Pilih Jabatan --</option>

        @foreach($listJabatan as $jabatan)
            <option value="{{ $jabatan }}">{{ $jabatan }}</option>
        @endforeach

        <option value="__new__">+ Tambah Jabatan Baru</option>
    </select>

    {{-- SATU-SATUNYA FIELD YANG DIKIRIM --}}
    <input type="text"
           name="jabatan[]"
           class="form-control mt-2 jabatan-input"
           placeholder="Masukkan jabatan"
           required>
</div>

                    {{-- NAMA --}}
                    <div class="form-group mt-2">
                        <label>Nama</label>
                        <input type="text" name="nama[]" class="form-control nama-input" required>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

<button type="button" class="btn btn-secondary mb-3" onclick="tambahBaris()">
    + Tambah Otorisasi
</button>

<button class="btn"
        style="background:#2994A4;color:white;width:100%;">
    SIMPAN OTORISASI
</button>

</form>
<script>
    const otorisasiData = @json($otorisasi);
</script>
<script>
function tambahBaris() {
    const wrapper = document.getElementById('otorisasi-wrapper');
    const row = wrapper.querySelector('.otorisasi-row').cloneNode(true);

    row.querySelector('.jabatan-input').value = '';
    row.querySelector('.nama-input').value = '';
    row.querySelector('.jabatan-select').value = '';

    wrapper.appendChild(row);
    initJabatanSelect();
}

function initJabatanSelect() {
    document.querySelectorAll('.jabatan-select').forEach((select, index) => {
        select.onchange = function () {
            const jabatanInput = document.querySelectorAll('.jabatan-input')[index];
            const namaInput    = document.querySelectorAll('.nama-input')[index];

            namaInput.value = '';

            if (this.value === '__new__') {
                jabatanInput.value = '';
                jabatanInput.placeholder = 'Masukkan jabatan baru';
                jabatanInput.focus();
            } else {
                jabatanInput.value = this.value;

                if (otorisasiData[this.value]) {
                    namaInput.value = otorisasiData[this.value].nama;
                }
            }
        }
    });
}

initJabatanSelect();
</script>


