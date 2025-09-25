@extends('layouts.app')

<style>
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
.btn:hover {
  background: #4e342e;
}
.btn-icon {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
</style>

<div class="main-content">
{{-- ====== BACKUP ====== --}}
<div class="settings-card">
  <h3>📦 Backup</h3>
  <p class="description">Kelola backup data sistem untuk keamanan aplikasi.</p>
   <a href="/backup" class="btn">Backup Sekarang</a>
</div>

{{-- ====== MAINTENANCE ====== --}}
<div class="settings-card">
  <h3>🛠️ Maintenance</h3>
  <p class="description">Aktifkan mode maintenance untuk menghentikan sementara akses user saat sistem diperbarui.</p>
  <a href="/maintenance" class="btn">Simpan Pengaturan</a>
</div>

{{-- ====== USER MANAGEMENT SHORTCUT ====== --}}
<div class="settings-card">
  <h3>👤 Manajemen User</h3>
  <p class="description">Kelola akun admin dan user sistem.</p>

  {{-- Tombol shortcut ke halaman user management --}}
  <a href="/add" class="btn btn-icon">
    ➕ Tambah / Kelola User
  </a>
</div>
</div>
