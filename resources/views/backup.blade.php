@extends('layouts.appAdmin')

<style>
/* ====== CARD STYLE ====== */
.settings-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  margin-bottom: 25px;
  padding: 20px;
}
.settings-card h3 {
  font-size: 18px;
  font-weight: 600;
  color: #4e342e;
  margin-bottom: 15px;
}
.settings-card .description {
  font-size: 14px;
  color: #6d4c41;
  margin-bottom: 15px;
}

/* ====== BUTTON ====== */
.btn {
  background: #6d4c41;
  color: white;
  border: none;
  padding: 8px 16px;
  font-size: 14px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.2s;
}
.btn:hover { background: #4e342e; }
.btn-outline {
  background: transparent;
  border: 1px solid #6d4c41;
  color: #6d4c41;
}
.btn-outline:hover { background: #6d4c41; color: white; }

/* ====== TABLE BACKUP LIST ====== */
.table { width: 100%; border-collapse: collapse; margin-top: 10px; }
.table th, .table td {
  border: 1px solid #e0dcd9;
  padding: 10px;
  font-size: 14px;
  text-align: left;
}
.table th { background: #f5f2f0; color: #4e342e; }
.table td { background: #fbf9f8; }
</style>

<div class="main-content">
  <div class="settings-card">
    <h3>📦 Backup</h3>
    <p class="description">Kelola backup data sistem untuk keamanan aplikasi.</p>
    
    {{-- Tombol Backup --}}
    <form action="{{ route('backup.create') }}" method="POST">
      @csrf
      <button type="submit" class="btn">Backup Sekarang</button>
    </form>

    <h4>Daftar Backup</h4>
    <table class="table">
      <thead>
        <tr>
          <th>Nama File</th>
          <th>Tanggal</th>
          <th>Ukuran</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($backups as $backup)
        <tr>
          <td>{{ $backup['file'] }}</td>
          <td>{{ $backup['date'] }}</td>
          <td>{{ $backup['size'] }}</td>
          <td>
            <a href="{{ route('backup.download', $backup['file']) }}" class="btn small">Download</a>
            <form action="{{ route('backup.delete', $backup['file']) }}" method="POST" style="display:inline;">
              @csrf
              @method('DELETE')
              <button class="btn-outline small">Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="4">Belum ada backup tersimpan</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <a href="/pengaturan" class="btn" style="margin-top:10px;">Kembali</a>
</div>
