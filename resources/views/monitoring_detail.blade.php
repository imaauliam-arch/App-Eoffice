@extends('layouts.app')

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f1ea; /* cream */
    margin: 0;
    padding: 0;
  }

  .main-content {
    padding: 30px;
  }

  .container {
    max-width: 800px;
    margin: 0 auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-top: 5px solid #8B5E3C; /* coklat tua */
  }

  h3 {
    margin-bottom: 20px;
    font-weight: 600;
    color: #5C4033; /* coklat gelap */
    border-bottom: 2px solid #d2b48c; /* tan */
    padding-bottom: 10px;
  }

  .table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
  }

  .table th, .table td {
    border: 1px solid #d3c2b0;
    padding: 12px 15px;
    text-align: left;
  }

  .table th {
    background-color: #8B5E3C; /* coklat tua */
    color: #fff;
    width: 30%;
  }

  .table td {
    background-color: #fdfbf7; /* soft cream */
  }

  .btn {
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s ease;
  }

  .btn-secondary {
    background-color: #a9745b;
    color: white;
    border: none;
  }

  .btn-secondary:hover {
    background-color: #8B5E3C;
  }
  </style>
<div class="main-content">
<div class="container">
  <h3>Detail Tender</h3>
  <table class="table table-bordered">
    <tr>
      <th>ID</th>
      <td>{{ $masterTender->id }}</td>
    </tr>
    <tr>
      <th>Nama Tender</th>
      <td>{{ $masterTender->nama_tender }}</td>
    </tr>
    <tr>
      <th>Klien</th>
      <td>{{ $masterTender->klien }}</td>
    </tr>
    <tr>
      <th>Lokasi</th>
      <td>{{ $masterTender->lokasi_tender }}</td>
    </tr>
    <tr>
      <th>Jenis Tender</th>
      <td>{{ $masterTender->jenis_tender }}</td>
    </tr>
    <tr>
      <th>Tanggal Mulai</th>
      <td>{{ \Carbon\Carbon::parse($masterTender->tgl_mulai)->format('d M Y') }}</td>
    </tr>
    <tr>
      <th>Tanggal Selesai</th>
      <td>{{ \Carbon\Carbon::parse($masterTender->tgl_selesai)->format('d M Y') }}</td>
    </tr>
    <tr>
      <th>Status Tender</th>
      <td>{{ $masterTender->status_tender }}</td>
    </tr>
    <tr>
      <th>Syarat Terpenuhi</th>
      <td>{{ $masterTender->syarat_terpenuhi ?? '-' }}</td>
    </tr>
    <tr>
      <th>Total Syarat</th>
      <td>{{ $masterTender->total_syarat ?? '-' }}</td>
    </tr>
    {{-- tambahkan field lain kalau ada --}}
  </table>

  <a href="{{ route('masterTender.index') }}" class="btn btn-secondary">Kembali</a>
  <a href="{{ route('masterTender.syarat', $masterTender->id) }}" class="btn btn-warning">
  Atur Syarat Dokumen
</a>
</div>
</div>
