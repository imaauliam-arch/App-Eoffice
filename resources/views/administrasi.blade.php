@extends('layouts.app')

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f4f6f9; /* abu soft */
    color: #3e2723; /* coklat tua */
  }

  h3 {
    font-weight: 600;
    color: #4e342e;
    border-left: 5px solid #6d4c41;
    padding-left: 12px;
  }

  .card {
    border-radius: 14px;
    border: none;
    background: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    overflow: hidden;
  }

  .table {
    border-collapse: separate !important;
    border-spacing: 0;
    border: 1px solid #d3c2b0; /* border luar tabel */
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

  thead.table-light {
    background: linear-gradient(90deg, #6d4c41, #8d6e63);
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    text-transform: uppercase;
    font-size: 14px;
    letter-spacing: 0.5px;
  }

  .table td, .table th {
    padding: 14px 16px;
    vertical-align: middle;
  }

  tbody tr {
    transition: all 0.3s ease;
  }

  tbody tr:hover {
    background: #fdf6f0;
    border-left: 4px solid #6d4c41;
    cursor: pointer;
  }

  /* Badge */
  .badge {
    padding: 7px 12px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  }

  .bg-secondary { background: #8d6e63 !important; }
  .bg-warning { background: #ffcc80 !important; color: #5d4037 !important; }
  .bg-success { background: #a5d6a7 !important; color: #2e7d32 !important; }
  .bg-dark { background: #4b3c39ff !important; color: #f5f5f5ff}

  /* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 6px; /* jarak ikon dengan teks */
  border-radius: 8px;
  font-size: 14px;
  padding: 8px 16px;
  font-weight: 600;
  transition: all 0.25s ease;
  box-shadow: 0 3px 8px rgba(0,0,0,0.08);
  text-decoration: none !important; /* biar ga kaya link */
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 14px rgba(0,0,0,0.12);
}

/* Variasi warna */
.btn-primary {
  background: #6d4c41;
  color: #fff !important;
  border: none;
}
.btn-primary:hover {
  background: #5d4037;
}

.btn-success {
  background: #8d6e63;
  color: #fff !important;
  border: none;
}
.btn-success:hover {
  background: #6d4c41;
}

</style>

<div class="main-content">
  <div class="container mt-4">
    <h3 class="mb-4">📑 Administrasi Tender</h3>

    <div class="card shadow-sm p-3">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>No ID</th>
            <th>Nama Tender</th>
            <th>Klien</th>
            <th>Lokasi</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tender as $index => $tender)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $tender->nama_tender }}</td>
              <td>{{ $tender->klien }}</td>
              <td>{{ $tender->lokasi_tender }}</td>
              <td>{{ $tender->jenis_tender }}</td>
              <td>
                @if($tender->status_tender == 'proses')
                  <span class="badge bg-secondary">Proses</span>
                @elseif($tender->status_tender == 'menunggu dokumen')
                  <span class="badge bg-warning">Menunggu Dokumen</span>
                @elseif($tender->status_tender == 'selesai')
                  <span class="badge bg-success">Selesai</span>
                @else
                  <span class="badge bg-dark">{{ $tender->status_tender }}</span>
                @endif
              </td>
              <td>
                <a href="{{ route('administrasiShow', $tender->id) }}" class="btn btn-primary">
                  📄 Lihat Dokumen
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
