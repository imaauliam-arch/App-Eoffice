@extends('layouts.app')
  <style>
    .container {
      max-width: 1100px;
      max-height: 600px;
      margin: 60px auto;
      padding: 20px;
      background-color: white;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    h1 {
    background-color: #f9f9f9;
      padding: 10px;
      border-radius: 5px;
      font-size: 30px;
    }
    .info-card {
      background-color: #f9f9f9;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 20px;
      border: 1px solid #ddd;
    }
    .info-card p {
      margin: 5px 0;
    }
    .doc-list {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 20px;
    }
    .btn {
      display: inline-block;
      padding: 10px 15px;
      background-color: #374151;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      font-size: 14px;
    }
    .btn:hover {
      background-color: #1f2937;
    }
    .status-badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; }
    .status-aktif { background: #16a34a; color: #000; }
    .status-menunggu { background: #facc15; color: #000; }
    .status-ditolak { background: #dc2626; color: #000; }
    .status-default { background: #6b7280; color: #000; }
  </style>
</head>
<body>

<div class="main-content">
  <div class="container">
    <h1>Syarat Dokumen Proyek</h1>

   <div class="info-card">
      <p><strong>Nama Tender:</strong> {{ $masterTender->nama_tender }}</p>
      <p><strong>Klien:</strong> {{ $masterTender->klien }}</p>
      <p><strong>Status:</strong> {{ $masterTender->status_tender }}</p>
      <p><strong>Tanggal Proyek:</strong> 
        {{ \Carbon\Carbon::parse($masterTender->tgl_proyek)->format('d M Y') }}
      </p>
    </div>

    <form action="{{ route('masterTender.updateSyarat', $masterTender->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="info-card">
        <h4>Pilih Dokumen yang Harus Dipenuhi:</h4>
        <div class="doc-list">
          @foreach($masterDokumenTender as $dokumen)
            <label>
              <input type="checkbox" name="dokumen_ids[]" value="{{ $dokumen->id }}">
              {{ $dokumen->jenis_dokumen }}
            </label>
          @endforeach
        </div>
        <button type="submit" class="btn">Simpan & Ubah Status</button>
        <a href="{{ route('masterTender.detail', $masterTender->id) }}" class="btn">Kembali</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
