@extends('layouts.app')

<div class="main-content">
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
  padding: 6px 14px;
  font-size: 14px;
  border-radius: 6px;
  cursor: pointer;
  transition: 0.2s;
  text-decoration: none;
}
.btn:hover {
  background: #4e342e;
}
.btn-icon {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}

/* ====== TABLE ====== */
.table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  font-size: 14px;
}

.table th {
  background: #6d4c41;
  color: white;
  text-align: left;
  padding: 10px;
}

.table td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}

.table tr:hover {
  background: #f9f2f0;
}
</style>

<div class="settings-card">
  <h3>👤 Manajemen User</h3>
  <p class="description">Tambah atau kelola akun admin/user untuk sistem ini.</p>

  <a href="/add" class="btn btn-icon">➕ Tambah User Baru</a>

  <table class="table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Admin Utama</td>
        <td>admin@example.com</td>
        <td>Super Admin</td>
        <td>
          <a href="#" class="btn btn-icon">✏️ Edit</a>
          <a href="#" class="btn btn-icon">🗑️ Hapus</a>
        </td>
      </tr>
    </tbody>
  </table>
</div>
</div>
