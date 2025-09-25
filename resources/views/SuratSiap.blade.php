@extends('layouts.app')

<style>
/* ====== GLOBAL ====== */
body {
  background: #f4f3f1;
  font-family: "Segoe UI", Arial, sans-serif;
  color: #3e2723;
}

/* ====== MAIN CONTENT ====== */
.main-content {
  max-width: 1100px;
  margin: 30px auto;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  padding: 25px;
}

/* ====== HEADING ====== */
h2 {
  font-size: 20px;
  font-weight: 600;
  color: #5d4037;
  margin-bottom: 20px;
}

/* ====== TABLE ====== */
.table {
  width: 100%;
  border-collapse: collapse;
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

/* ====== BUTTONS ====== */
.btn {
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  padding: 6px 12px;
  transition: all 0.3s ease;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  border: none;
}

.btn-success {
  background: #6d4c41;
  color: #fff;
}
.btn-success:hover {
  background: #4e342e;
}

.btn-danger {
  background: #a1887f;
  color: #fff;
}
.btn-danger:hover {
  background: #6d4c41;
}
</style>

<div class="main-content">
  <h2>📑 Surat Siap Disetujui</h2>
  <table class="table">
      <thead>
          <tr>
              <th>Nomor</th>
              <th>Tanggal</th>
              <th>Jenis</th>
              <th>Perihal</th>
              <th>Tujuan</th>
              <th>Aksi</th>
          </tr>
      </thead>
      <tbody>
          @foreach($suratSiap as $item)
          <tr>
              <td>{{ $item->nomor_surat ?? '-' }}</td>
              <td>{{ $item->tanggal_surat }}</td>
              <td>{{ $item->jenisSurat->nama_jenisSurat }}</td>
              <td>{{ $item->perihal }}</td>
              <td>{{ $item->tujuan_surat }}</td>
              <td>
                  <form action="{{ route('SuratSiap.setujui', $item->id) }}" method="POST" style="display:inline">
                      @csrf
                      <button class="btn btn-success btn-sm">✔ Setujui</button>
                  </form>
                  <br>
                  <form action="{{ route('SuratSiap.tolak', $item->id) }}" method="POST" style="display:inline">
                      @csrf
                      <button class="btn btn-danger btn-sm">✖ Tolak</button>
                  </form>
              </td>
          </tr>
          @endforeach
      </tbody>
  </table>
</div>
