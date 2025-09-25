@extends('layouts.app')

<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f1ea;
    margin: 0;
    padding: 0;
}

.main-content {
    padding: 30px;
}

.container {
    max-width: 900px;
    margin: 0 auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    border-top: 5px solid #8B5E3C; /* Coklat tua */
}

h3 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #5C4033; /* Coklat gelap */
    border-bottom: 2px solid #d2b48c; /* Tan */
    padding-bottom: 10px;
}

.card {
    background-color: #fdfbf7;
    border: 1px solid #d3c2b0;
    border-radius: 10px;
    margin-bottom: 20px;
    padding: 20px;
    
}

.card h5 {
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: 600;
     text-align: left;
}

p {
    text-align: left;
}

.list-group {
    list-style: none;
    padding: 0;
    margin: 0;
}

.list-group-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fff8f0;
    border: 1px solid #d3c2b0;
    border-radius: 8px;
    padding: 10px 15px;
    margin-bottom: 8px;
    color: #4b3a2e;
}

.list-group-item a {
    text-decoration: none;
    font-size: 13px;
    background-color: #8B5E3C;
    color: #fff;
    padding: 5px 12px;
    border-radius: 6px;
    transition: 0.3s ease;
}

.list-group-item a:hover {
    background-color: #a9745b;
}

.text-muted {
    color: #6b5e4c !important;
}
</style>

<div class="main-content">
  <div class="container">
    <h3>📄 Detail Dokumen Tender</h2>

    <div class="card">
    <h5>Informasi Tender</h5>
    <p><strong>Nama Proyek:</strong> {{ $tender->nama_tender }}</p>
    <p><strong>Klien:</strong> {{ $tender->klien }}</p>
    <p><strong>Lokasi:</strong> {{ $tender->lokasi_tender }}</p>
    <p><strong>Jenis:</strong> {{ $tender->jenis_tender }}</p>
    <p><strong>Tanggal Mulai:</strong> {{ \Carbon\Carbon::parse($tender->tgl_mulai)->format('d M Y') }}</p>
    <p><strong>Tanggal Selesai:</strong> {{ \Carbon\Carbon::parse($tender->tgl_selesai)->format('d M Y') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($tender->status_tender) }}</p>
    </div>

    <div class="card">
        <h5>📑 Syarat Dokumen</h5>

        @if($dokumen->count())
            <ul class="list-group">
                @foreach($dokumen as $d)
                    <li class="list-group-item">
                        {{ $d->jenis_dokumen }}
                        <a href="{{ asset('storage/'.$d->template_dokumen) }}" target="_blank">
                            📥 Download Template
                        </a>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Belum ada syarat dokumen ditambahkan.</p>
        @endif
    </div>
       <a href="{{ route('checklist', $tender->id) }}" 
   style="display:inline-block; margin-top:20px; background:#8B5E3C; color:#fff; padding:10px 18px; border-radius:8px; text-decoration:none;">
   📋 Lanjut ke Checklist Dokumen
</a>


</div>
