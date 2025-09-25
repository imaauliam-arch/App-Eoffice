@extends('layouts.app')

<style>
/* ====== GLOBAL ====== */
body {
  background: #f4f3f1;
  font-family: "Segoe UI", Arial, sans-serif;
  color: #3e2723;
}

/* ====== CONTAINER ====== */
.container {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  padding: 25px;
}

/* ====== HEADING ====== */
h3 {
  font-size: 20px;
  font-weight: 600;
  color: #5d4037;
  margin-bottom: 20px;
}

/* ====== TABLE ====== */
.table {
  border-collapse: collapse;
  width: 100%;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table thead {
  background: #6d4c41; /* coklat tua */
  color: #fff;
}

.table th, .table td {
  padding: 12px 15px;
  font-size: 14px;
  border-bottom: 1px solid #e0dcd9;
}

.table tbody tr:hover {
  background: #f5f2f0; /* coklat muda */
  transition: 0.2s;
}

/* ====== BUTTON ====== */
.btn {
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  padding: 6px 14px;
  transition: all 0.3s ease;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
}

.btn-primary {
  background: #6d4c41;
  border: none;
  color: #fff;
  box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}

.btn-primary:hover {
  background: #4e342e;
  color: #fff;
}
</style>

<div class="main-content">
  <div class="container mt-4">
      <h3>📑 Tender Siap Ditandatangani</h3>

      @if($tenderSiap->count())
          <table class="table table-bordered mt-3">
              <thead>
                  <tr>
                      <th>#</th>
                      <th>Nama Tender</th>
                      <th>Klien</th>
                      <th>Lokasi</th>
                      <th>Jenis</th>
                      <th>Aksi</th>
                  </tr>
              </thead>
              <tbody>
                  @foreach($tenderSiap as $index => $tender)
                      <tr>
                          <td>{{ $index + 1 }}</td>
                          <td>{{ $tender->nama_tender }}</td>
                          <td>{{ $tender->klien }}</td>
                          <td>{{ $tender->lokasi_tender }}</td>
                          <td>{{ $tender->jenis_tender }}</td>
                          <td>
                              <a href="{{ route('penandatanganShow', $tender->id) }}" class="btn btn-primary">📄 Lihat & Tanda Tangan</a>
                          </td>
                      </tr>
                  @endforeach
              </tbody>
          </table>
      @else
          <p class="text-muted">Belum ada tender yang siap ditandatangani.</p>
      @endif
  </div>
</div>
