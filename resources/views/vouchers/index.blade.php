<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Management Voucher & Promo</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px;
    font-family: Arial, sans-serif;
    background: #eee4da;
    color: #3b261e;
}

.container {
    max-width: 1250px;
    margin: auto;
}

/* HEADER */
.header {
    background: linear-gradient(135deg, #3b261e, #76513c);
    color: white;
    padding: 30px;
    border-radius: 12px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
}

.header-info h1 {
    margin: 0 0 10px;
}

.header-info p {
    margin: 0;
    color: #e8d8c8;
}

.btn-kembali {
    display: inline-block;
    background: white;
    color: #3b261e;
    padding: 12px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    white-space: nowrap;
    transition: 0.3s;
}

.btn-kembali:hover {
    background: #e8d8c8;
}

/* SUMMARY */
.summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.summary-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 12px #3b261e12;
}

.summary-card h3 {
    margin: 0 0 10px;
    color: #76513c;
    font-size: 14px;
}

.summary-card strong {
    font-size: 25px;
}

/* CONTENT */
.content {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px #3b261e12;
}

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}

/* BUTTON */
button, .btn {
    border: none;
    border-radius: 6px;
    padding: 11px 16px;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
}

.primary {
    background: #6b4635;
    color: white;
}

.secondary {
    background: #d8c2ad;
    color: #3b261e;
}

.danger {
    background: #3b261e;
    color: white;
}

button:hover, .btn:hover {
    opacity: .85;
}

/* TABLE */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #e8ddd2;
    text-align: left;
}

th {
    background: #6b4635;
    color: white;
}

tbody tr:hover {
    background: #f7f3ee;
}

/* STATUS */
.status {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #e8d8c8;
    font-size: 12px;
    font-weight: bold;
}

.alert {
    padding: 13px;
    background: #e8d8c8;
    border-radius: 6px;
    margin-bottom: 15px;
}

.empty {
    text-align: center;
    padding: 25px;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(35, 22, 16, .65);
    z-index: 10;
    padding: 20px;
    overflow-y: auto;
}

.modal.show {
    display: flex;
    align-items: flex-start;
    justify-content: center;
}

.modal-box {
    background: white;
    width: 100%;
    max-width: 700px;
    padding: 25px;
    border-radius: 12px;
    margin: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.close {
    background: #eee4da;
    color: #3b261e;
    font-size: 20px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
}

input, select, textarea {
    width: 100%;
    padding: 11px;
    border: 1px solid #cbb8a8;
    border-radius: 6px;
    font-size: 14px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}

/* RESPONSIVE */
@media(max-width: 650px) {
    body {
        padding: 15px;
    }

    .header {
        flex-direction: column;
        align-items: flex-start;
        padding: 22px;
    }

    .header-info h1 {
        font-size: 22px;
    }

    .btn-kembali {
        align-self: flex-end;
    }

    .summary {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="header-info">
            <h1>MANAGEMENT VOUCHER & PROMO</h1>
            <p>Kelola voucher dan promo dengan mudah dalam satu halaman.</p>
        </div>

        <a href="{{ route('profil.index') }}" class="btn-kembali">
            ← Kembali
        </a>

    </div>

    <!-- SUMMARY -->
    <div class="summary">

        <div class="summary-card">
            <h3>Total Voucher</h3>
            <strong>{{ $vouchers->count() }}</strong>
        </div>

        <div class="summary-card">
            <h3>Voucher Aktif</h3>
            <strong>{{ $vouchers->where('status', 'Aktif')->count() }}</strong>
        </div>

        <div class="summary-card">
            <h3>Voucher Nonaktif</h3>
            <strong>{{ $vouchers->where('status', 'Nonaktif')->count() }}</strong>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="content">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="toolbar">

            <div>
                <h2 style="margin:0 0 6px;">Daftar Voucher</h2>
                <small>Data voucher dan promo yang tersimpan.</small>
            </div>

            <button class="primary" onclick="openAdd()">
                + Tambah Voucher
            </button>

        </div>

        <!-- TABEL VOUCHER -->
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Voucher</th>
                        <th>Jenis Diskon</th>
                        <th>Nilai Diskon</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse(($vouchers ?? collect()) as $index => $voucher)

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $voucher->kode }}</strong>
                        </td>

                        <td>{{ $voucher->nama }}</td>

                        <td>{{ $voucher->jenis_diskon }}</td>

                        <td>
                            @if($voucher->jenis_diskon == 'Nominal')
                                Rp {{ number_format($voucher->nilai_diskon, 0, ',', '.') }}
                            @else
                                {{ $voucher->nilai_diskon }}%
                            @endif
                        </td>

                        <td>{{ $voucher->kuota }}</td>

                        <td>
                            <span class="status">
                                {{ $voucher->status }}
                            </span>
                        </td>

                        <td>

                            <button
                                class="secondary"
                                onclick="openEdit(this)"
                                data-url="{{ route('vouchers.update', $voucher->id) }}"
                                data-kode="{{ $voucher->kode }}"
                                data-nama="{{ $voucher->nama }}"
                                data-jenis="{{ $voucher->jenis_diskon }}"
                                data-nilai="{{ $voucher->nilai_diskon }}"
                                data-minimal="{{ $voucher->minimal_belanja }}"
                                data-kuota="{{ $voucher->kuota }}"
                                data-mulai="{{ $voucher->tanggal_mulai }}"
                                data-berakhir="{{ $voucher->tanggal_berakhir }}"
                                data-status="{{ $voucher->status }}"
                                data-syarat="{{ $voucher->syarat }}">
                                Edit
                            </button>

                            <form
                                action="{{ route('vouchers.destroy', $voucher->id) }}"
                                method="POST"
                                style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus voucher ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="danger" type="submit">
                                    Hapus
                                </button>

                            </form>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada data voucher.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </div>
</div>

<!-- MODAL TAMBAH DAN EDIT -->
<div class="modal" id="voucherModal">

    <div class="modal-box">

        <div class="modal-header">
            <h2 id="modalTitle">Tambah Voucher</h2>

            <button
                type="button"
                class="close"
                onclick="closeModal()">
                ×
            </button>
        </div>

        <form
            id="voucherForm"
            method="POST"
            action="{{ route('vouchers.store') }}">

            @csrf

            <div id="methodField"></div>

            <div class="form-grid">

                <div class="form-group">
                    <label>Kode Voucher</label>
                    <input type="text" name="kode" id="kode" required>
                </div>

                <div class="form-group">
                    <label>Nama Voucher</label>
                    <input type="text" name="nama" id="nama" required>
                </div>

                <div class="form-group">
                    <label>Jenis Diskon</label>

                    <select name="jenis_diskon" id="jenis_diskon" required>
                        <option value="">Pilih jenis</option>
                        <option value="Persen">Persen</option>
                        <option value="Nominal">Nominal</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nilai Diskon</label>

                    <input
                        type="number"
                        name="nilai_diskon"
                        id="nilai_diskon"
                        min="0"
                        step="any"
                        required>
                </div>

                <div class="form-group">
                    <label>Minimal Belanja</label>

                    <input
                        type="number"
                        name="minimal_belanja"
                        id="minimal_belanja"
                        min="0"
                        required>
                </div>

                <div class="form-group">
                    <label>Kuota</label>

                    <input
                        type="number"
                        name="kuota"
                        id="kuota"
                        min="0"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Mulai</label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Berakhir</label>

                    <input
                        type="date"
                        name="tanggal_berakhir"
                        id="tanggal_berakhir"
                        required>
                </div>

                <div class="form-group">
                    <label>Status</label>

                    <select name="status" id="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Syarat dan Ketentuan</label>

                    <textarea
                        name="syarat"
                        id="syarat"
                        rows="3"></textarea>
                </div>

            </div>

            <div class="form-actions">

                <button type="submit" class="primary">
                    Simpan Voucher
                </button>

                <button
                    type="button"
                    class="secondary"
                    onclick="closeModal()">
                    Batal
                </button>

            </div>

        </form>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
const modal = document.getElementById('voucherModal');
const form = document.getElementById('voucherForm');

function openAdd() {
    form.reset();

    form.action = "{{ route('vouchers.store') }}";

    document.getElementById('methodField').innerHTML = '';

    document.getElementById('modalTitle').textContent =
        'Tambah Voucher';

    modal.classList.add('show');
}

function openEdit(button) {
    form.reset();

    form.action = button.dataset.url;

    document.getElementById('methodField').innerHTML =
        '<input type="hidden" name="_method" value="PUT">';

    document.getElementById('modalTitle').textContent =
        'Edit Voucher';

    const fields = [
        'kode',
        'nama',
        'jenis_diskon',
        'nilai_diskon',
        'minimal_belanja',
        'kuota',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
        'syarat'
    ];

    const dataFields = [
        'kode',
        'nama',
        'jenis',
        'nilai',
        'minimal',
        'kuota',
        'mulai',
        'berakhir',
        'status',
        'syarat'
    ];

    fields.forEach((field, index) => {
        document.getElementById(field).value =
            button.dataset[dataFields[index]] || '';
    });

    modal.classList.add('show');
}

function closeModal() {
    modal.classList.remove('show');
}

modal.addEventListener('click', function(event) {
    if (event.target === modal) {
        closeModal();
    }
});
</script>

</body>
</html>