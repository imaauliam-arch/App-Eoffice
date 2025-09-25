@extends('layouts.app')

<style>
/* ====== RESET & BASE ====== */
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #f7f5f2;
  color: #3e2723;
  line-height: 1.6;
  padding: 20px;
}

/* ====== CARD ====== */
.card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  padding: 20px;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 2px solid #efebe9;
  margin-bottom: 15px;
  padding-bottom: 10px;
}
.card-header h3 { font-size: 20px; font-weight: 600; color: #4e342e; }
.card-header .btn {
  background: #6d4c41;
  color: white;
  border: none;
  padding: 6px 14px;
  font-size: 13px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.2s;
}
.card-header .btn:hover { background: #5d4037; }

/* ====== DOCUMENT LIST ====== */
.document-list { display: flex; flex-direction: column; gap: 12px; }
.document-item {
  background: #fbf9f8;
  border: 1px solid #e0dcd9;
  border-radius: 10px;
  padding: 16px;
  transition: all 0.2s ease;
}
.document-item:hover { background: #f5f2f0; border-color: #d7ccc8; }
.doc-title { font-size: 16px; font-weight: 600; color: #3e2723; }
.doc-info { font-size: 14px; color: #6d4c41; margin-top: 2px; }
.doc-status {
  font-size: 13px;
  color: #2e7d32;
  margin: 5px 0;
  font-weight: 500;
}
.doc-actions { margin-top: 14px; text-align: center; }

/* ====== BUTTON STYLE ====== */
.btn-action {
  background: #795548; /* coklat elegan */
  color: #fff;
  border: none;
  padding: 8px 18px;
  font-size: 14px;
  font-weight: 500;
  border-radius: 8px;
  cursor: pointer;
  text-decoration: none; /* hilang underline link */
  display: inline-block;
  margin: 0 5px;
  box-shadow: 0 3px 6px rgba(0,0,0,0.1);
  transition: all 0.25s ease;
}
.btn-action:hover {
  background: #5d4037;
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

/* ====== DROPDOWN ATTACHMENT ====== */
.dropdown {
  position: relative;
  display: inline-block;
}
.dropdown-content {
  display: none;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  background: #fff;
  border: 1px solid #e0dcd9;
  border-radius: 8px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  min-width: 220px;
  z-index: 10;
  margin-top: 6px;
}
.dropdown-content a {
  display: block;
  padding: 10px 14px;
  font-size: 13px;
  color: #4e342e;
  text-decoration: none;
}
.dropdown-content a:hover {
  background: #f5f2f0;
}
.dropdown:hover .dropdown-content { display: block; }

/* ====== RESPONSIVE ====== */
@media (max-width: 768px) {
  .card { padding: 15px; }
  .doc-title { font-size: 15px; }
}
</style>

<div class="main-content">
  <div class="card">
    <div class="card-header with-filter">
      <h3>Laporan Dokumen Syarat Proyek</h3>

      <!-- Filter/Search -->
      <form action="{{ route('laporan.index') }}" method="GET" style="display:flex; gap:8px; align-items:center;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari dokumen..." 
              style="padding:6px 10px; border:1px solid #d7ccc8; border-radius:6px; font-size:13px; width:200px;">
        <button type="submit" class="btn small">🔍 Cari</button>
      </form>
    </div>

    <div class="document-list">
      @forelse($laporan as $tender)
        <div class="document-item">
          <div class="doc-title">{{ $tender->nama_tender }}</div>
          <div class="doc-info">Klien: {{ $tender->klien }}</div>
          <div class="doc-status">Status: {{ $tender->status_tender }}</div>

          <div class="doc-actions">
            <!-- Tombol Lihat -->
            <a href="{{ route('penandatanganShow', $tender->id) }}" class="btn-action"> Lihat</a>

            <!-- Tombol Dropdown Attachment -->
            @if($tender->dokumenUser->count())
              <div class="dropdown">
                <a href="javascript:void(0)" class="btn-action"> Attachment</a>
                <div class="dropdown-content">
                  @foreach($tender->dokumenUser as $doc)
                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank">
                      📑 Dokumen {{ $loop->iteration }}
                    </a>
                  @endforeach
                </div>
              </div>
            @else
              <span style="font-size:13px; color:#9e9e9e;">Tidak ada attachment</span>
            @endif
          </div>
        </div>
      @empty
        <p class="text-muted">Belum ada tender disetujui.</p>
      @endforelse
    </div>
  </div>
</div>
