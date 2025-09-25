@extends('layouts.app')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* ====== RESET ====== */
* { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: Arial, sans-serif; background-color: #f9f9f9; }

/* ====== CONTAINER ====== */
.container {
    max-width: 1400px;
    margin: 30px auto;
    padding: 25px;
    border-radius: 12px;
    background: white;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
.container h2 { font-size: 26px; margin-bottom: 20px; font-weight: bold; color: #333; }

/* ====== GRID FILTER ====== */
.row { display: flex; flex-wrap: wrap; margin: -10px; }
.col { padding: 10px; flex: 1; min-width: 180px; }
label { display: block; font-size: 14px; margin-bottom: 6px; font-weight: bold; color: #444; }
.input, select { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }

/* ====== BUTTONS ====== */
.btn { display: inline-block; padding: 6px 14px; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; transition: 0.2s; }
.btn-sm { padding: 5px 10px; font-size: 13px; }

/* ====== TABLE ====== */
.table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
.table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: center; vertical-align: middle; }
.table th { background: #6d4619; color: white; text-transform: uppercase; }
.table tbody tr:nth-child(even) { background: #f8f9fa; }
.table tbody tr:hover { background: #f1f5ff; }

/* ====== STATUS BADGES ====== */
.status-badge { padding: 5px 12px; border-radius: 20px; color: white; font-size: 12px; font-weight: bold; }
.Terkirim { background: #0d6efd; }
.Menunggu { background: #ffc107; color: black; }
.Draft { background: #6c757d; }
.Disetujui { background: #198754; }
.Ditolak { background: #dc3545; }

/* ====== ACTION BUTTONS ====== */
.table td .action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: center;
}

.table td .btn {
    border-radius: 8px;
    font-size: 13px;
    padding: 5px 10px;
    min-width: 70px;
}

.btn-outline-primary { border: 1px solid #0d6efd; color: #0d6efd; background: white; }
.btn-outline-primary:hover { background: #0d6efd; color: white; }

.btn-outline-success { border: 1px solid #198754; color: #198754; background: white; }
.btn-outline-success:hover { background: #198754; color: white; }

.btn-outline-warning { border: 1px solid #ffc107; color: #e0a800; background: white; }
.btn-outline-warning:hover { background: #ffc107; color: black; }

.btn-outline-danger { border: 1px solid #dc3545; color: #dc3545; background: white; }
.btn-outline-danger:hover { background: #dc3545; color: white; }

/* ====== PAGINATION ====== */
.pagination { display: flex; justify-content: center; margin-top: 20px; list-style: none; }
.pagination li { margin: 0 4px; }
.pagination a, .pagination span { display: block; padding: 6px 12px; border: 1px solid #ddd; border-radius: 5px; color: #004080; font-size: 14px; text-decoration: none; }
.pagination a:hover { background: #e9ecef; }
.pagination .active span { background: #004080; color: white; border-color: #004080; }
</style>

<div class="main-content">
    <div class="container">
        <h2>Daftar Surat Keluar</h2>

        {{-- Filter & Search --}}
        <div class="row">
            <div class="col">
                <label>Status :</label>
                <select>
                    <option>Semua Status</option>
                    <option>Terkirim</option>
                    <option>Menunggu Persetujuan</option>
                    <option>Disetujui</option>
                    <option>Ditolak</option>
                </select>
            </div>
            <div class="col">
                <label>Tanggal Mulai :</label>
                <input type="date" class="input">
            </div>
            <div class="col">
                <label>Tanggal Selesai :</label>
                <input type="date" class="input">
            </div>
            <div class="col">
                <label>Jenis Surat :</label>
                <select>
                    <option>Semua Jenis</option>
                    @foreach($jenisSurat ?? [] as $jenis)
                    <option value="{{ $jenis->id ?? $jenis->nama_jenisSurat }}">
                        {{ $jenis->nama_jenisSurat }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col">
                <label>Cari :</label>
                <input type="text" class="input" placeholder="Cari surat...">
            </div>
        </div>

        {{-- Table --}}
        <table class="table">
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Jenis Surat</th>
                    <th>Perihal</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($SuratKeluar as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nomor_surat ?? '-' }}</td>
                    <td>{{ $item->tanggal_surat }}</td>
                    <td>{{ $item->jenisSurat->nama_jenisSurat ?? '' }}</td>
                    <td>{{ $item->perihal }}</td>
                    <td>{{ $item->tujuan_surat }}</td>
                    <td>
                        <span class="status-badge {{ $item->status ?? 'Draft' }}">
                            {{ $item->status ?? 'Draft' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            {{-- Semua bisa lihat & unduh --}}
                            <button class="btn btn-outline-primary btn-sm btn-detail" data-id="{{ $item->id }}">Lihat</button>
                            <a href="{{ route('surat-keluar.download', $item->id) }}" class="btn btn-outline-success btn-sm">Unduh</a>

                            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'pemeriksa')
                            {{-- tombol admin & pemeriksa --}}
                                <a href="{{ route('surat-keluar.edit', $item->id) }}" class="btn btn-outline-warning btn-sm">Edit</a>
                                
                                <form action="{{ route('surat-keluar.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                                </form>

                                <form action="{{ route('surat-keluar.kirim', $item->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary btn-sm">Kirim</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">Belum ada data surat keluar</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Modal Detail Surat --}}
        <div class="modal fade" id="detailSuratModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Detail Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div id="modalContent">Loading...</div>
              </div>
            </div>
          </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $SuratKeluar->links() }}
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const modal = new bootstrap.Modal(document.getElementById('detailSuratModal'));
    const modalContent = document.getElementById('modalContent');

    document.querySelectorAll('.btn-detail').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            modalContent.innerHTML = 'Loading...';
            modal.show();

            fetch(`/surat-keluar/${id}`)
                .then(res => res.json())
                .then(data => {
                    if(data.status === 1){
                        const surat = data.data;

                        modalContent.innerHTML = `
                            <p><strong>Nomor Surat:</strong> ${surat.nomor}</p>
                            <p><strong>Tanggal Surat:</strong> ${surat.tanggal_surat}</p>
                            <p><strong>Jenis Surat:</strong> ${surat.jenis_surat}</p>
                            <p><strong>Perihal:</strong> ${surat.perihal}</p>
                            <p><strong>Tujuan:</strong> ${surat.tujuan_surat}</p>
                            <p><strong>Status:</strong> ${surat.status}</p>
                            ${surat.file_surat ? '<p><em>File akan otomatis terunduh...</em></p>' : ''}
                        `;

                        if(surat.file_surat){
                            const a = document.createElement('a');
                            a.href = `/storage/${surat.file_surat}`;
                            a.download = `${surat.nomor || 'surat'}.pdf`;
                            document.body.appendChild(a);
                            a.click();
                            document.body.removeChild(a);
                        }
                    } else {
                        modalContent.innerHTML = 'Gagal memuat data.';
                    }
                })
                .catch(() => { modalContent.innerHTML = 'Terjadi kesalahan.'; });
        });
    });
});
</script>
