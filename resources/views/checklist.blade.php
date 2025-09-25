@extends('layouts.app')

<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
    color: #333;
}

.main-content {
    display: flex;
    justify-content: center;
    padding: 50px 20px;
}

.card {
    background-color: #ffffff;
    border-radius: 16px;
    padding: 35px 30px;
    width: 100%;
    max-width: 800px;
    box-shadow: 0 6px 25px rgba(0,0,0,0.08);
}

.card h2 {
    margin-top: 0;
    margin-bottom: 25px;
    font-size: 1.9rem;
    font-weight: 700;
    color: #5C4033;
    border-bottom: 2px solid #d2b48c;
    padding-bottom: 12px;
    text-align: left; /* rata kiri */
}

.card .project-info {
    text-align: left;
    background: linear-gradient(135deg, #faf7f3, #fdfcfb);
    padding: 20px 22px;
    border-radius: 10px;
    margin-bottom: 30px;
    border: 1px solid #e5ded6;
}

.card .project-info p {
    margin: 6px 0;
    font-size: 0.95rem;
    color: #4b3a2e;
    text-align: left; /* pastikan rata kiri */
}

form {
    text-align: left; /* semua isi form rata kiri */
}

form .doc-item {
    margin-bottom: 22px;
}

form .doc-item label {
    display: block;
    font-weight: 600;
    margin-bottom: 10px;
    color: #5C4033;
    font-size: 0.95rem;
    text-align: left;
}

form .doc-item input[type="file"] {
    display: block;
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #d3c2b0;
    border-radius: 8px;
    font-size: 0.95rem;
    background-color: #fffdfb;
    transition: border-color 0.25s, box-shadow 0.25s;
}

form .doc-item input[type="file"]:focus {
    outline: none;
    border-color: #8B5E3C;
    box-shadow: 0 0 6px rgba(139, 94, 60, 0.3);
}

form button {
    background: linear-gradient(135deg, #8B5E3C, #a9745b);
    color: #fff;
    border: none;
    padding: 12px 22px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-top: 10px;
    box-shadow: 0 4px 10px rgba(139, 94, 60, 0.25);
    display: inline-block; /* biar rata kiri, bukan full width */
    text-align: left;
}

form button:hover {
    background: linear-gradient(135deg, #a9745b, #8B5E3C);
    box-shadow: 0 6px 14px rgba(139, 94, 60, 0.35);
    transform: translateY(-1px);
}

a.btn-back {
    display: inline-block;
    margin-top: 20px;
    color: #fff;
    background: #8B5E3C;
    padding: 10px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    text-align: left;
}

a.btn-back:hover {
    background: #a9745b;
    transform: translateY(-1px);
}
</style>

<div class="main-content">
    <div class="card">
        <h2>📋 Update Checklist Dokumen</h2>

        <!-- Info proyek -->
        <div class="project-info">
            <p><b>Nama Proyek:</b> {{ $tender->nama_tender }}</p>
            <p><b>Klien:</b> {{ $tender->klien }}</p>
            <p><b>Lokasi:</b> {{ $tender->lokasi_tender }}</p>
            <p><b>Jenis Proyek:</b> {{ $tender->jenis_tender }}</p>
            <p><b>Tanggal:</b> {{ \Carbon\Carbon::parse($tender->tgl_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($tender->tgl_selesai)->format('d M Y') }}</p>
        </div>

        <!-- Form upload -->
        @if($dokumen->count() > 0)
        <form action="{{ route('administrasiUp', $tender->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @foreach($dokumen as $doc)
                <div class="doc-item">
                    <label>{{ $doc->jenis_dokumen }}</label>
                    <input type="file" name="files[{{ $doc->id }}]">
                </div>
            @endforeach

            <button type="submit">📤 Upload Semua Dokumen</button>
        </form>
        @else
            <p class="text-muted">Belum ada syarat dokumen ditambahkan.</p>
        @endif

        <a href="{{ route('administrasi.index') }}" class="btn-back">
            ← Kembali
        </a>
    
    </div>
</div>
