@extends('layouts.app')

<style>
/* ===== BASE ===== */
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #f5f3f1;
  color: #3e2723;
  padding: 30px;
}

/* ===== CONTAINER ===== */
.container {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  padding: 25px;
  max-width: 800px;
  margin: auto;
}

/* ===== HEADING ===== */
h3 {
  color: #5d4037;
  font-weight: 600;
  border-bottom: 2px solid #d7ccc8;
  padding-bottom: 10px;
  margin-bottom: 20px;
}

/* ===== DETAIL TEXT ===== */
p {
  margin-bottom: 8px;
  font-size: 15px;
}
p strong {
  color: #4e342e;
}

/* ===== BUTTONS ===== */
.btn {
  display: inline-block;
  border: none;
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 14px;
  cursor: pointer;
  transition: 0.2s;
  text-decoration: none;
}

/* Hijau untuk setujui */
.btn-success {
  background-color: #795548;
  color: #fff;
}
.btn-success:hover {
  background-color: #5d4037;
}

/* Abu-abu untuk kembali */
.btn-secondary {
  background-color: #d7ccc8;
  color: #3e2723;
}
.btn-secondary:hover {
  background-color: #a1887f;
  color: #fff;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 600px) {
  .container {
    padding: 15px;
  }
  .btn {
    width: 100%;
    margin-top: 8px;
  }
}
</style>

<div class="main-content">
  <div class="container mt-4">
      <h3>📄 Detail Tender</h3>

      <p><strong>No ID:</strong> {{ $tender->id }}</p>
      <p><strong>Nama Tender:</strong> {{ $tender->nama_tender }}</p>
      <p><strong>Klien:</strong> {{ $tender->klien }}</p>
      <p><strong>Lokasi:</strong> {{ $tender->lokasi_tender }}</p>
      <p><strong>Jenis:</strong> {{ $tender->jenis_tender }}</p>
      <p><strong>Status:</strong> {{ $tender->status_tender }}</p>
      <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($tender->tgl_mulai)->format('d M Y') }} </p>
      <p><strong>Tanggal Selesai:</strong> {{ \Carbon\Carbon::parse($tender->tgl_selesai)->format('d M Y') }} </p>


      {{-- Tombol Setujui --}}
      @if($tender->status_tender == 'Menunggu Persetujuan')
          <form action="{{ route('penandatangan.approve', $tender->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-success">
                  ✔ Setujui & Tanda Tangani
              </button>
          </form>
      @endif

      <a href="{{ route('laporan.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
  </div>
</div>
