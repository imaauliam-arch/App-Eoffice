@extends('layouts.app')

@section('content')
<style>
.form-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.08);
  margin-bottom: 25px;
  padding: 25px;
  max-width: 600px;
}

.form-card h3 {
  font-size: 23px;
  font-weight: 600;
  color: #4e342e;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
}
.form-group label {
  display: block;
  font-size: 14px;
  font-weight: 600;
  color: #5d4037;
  margin-bottom: 6px;
}
.form-group input, 
.form-group select {
  width: 100%;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  font-size: 14px;
}

.btn-submit {
  background: #6d4c41;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
}
.btn-submit:hover {
  background: #4e342e;
}
</style>

<div class="main-content">
<div class="form-card">
  <h3>Tambah User Baru</h3>
  <form action="{{ route('admin.users.store') }}" method="POST">
    @csrf
    <div class="form-group">
      <label>Nama</label>
      <input type="text" name="name" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" required>
    </div>
    <div class="form-group">
      <label>Konfirmasi Password</label>
      <input type="password" name="password_confirmation" required>
    </div>
    <div class="form-group">
      <label>Role</label>
      <select name="role" required>
        <option value="Admin">Admin</option>
        <option value="Super Admin">Super Admin</option>
      </select>
    </div>
    <button type="submit" class="btn-submit">💾 Simpan User</button>
  </form>
</div>
</div>
