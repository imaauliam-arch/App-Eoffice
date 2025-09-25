@extends('layouts.app')

<style>
/* ====== CARD ====== */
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
  background: #6d4c41; /* coklat susu */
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
.btn-outline {
  background: transparent;
  border: 1px solid #6d4c41;
  color: #6d4c41;
}
.btn-outline:hover {
  background: #6d4c41;
  color: white;
}

/* ====== FORM INPUT ====== */
input, select, textarea {
  width: 100%;
  padding: 8px;
  border: 1px solid #d7ccc8;
  border-radius: 6px;
  font-size: 14px;
  margin-bottom: 12px;
}
label {
  font-weight: 500;
  color: #3e2723;
  margin-bottom: 5px;
  display: block;
}

/* ====== SWITCH ====== */
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
  margin-bottom: 15px;
}
.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}
.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #ccc;
  transition: .4s;
  border-radius: 26px;
}
.slider:before {
  position: absolute;
  content: "";
  height: 20px; width: 20px;
  left: 3px; bottom: 3px;
  background-color: white;
  transition: .4s;
  border-radius: 50%;
}
input:checked + .slider {
  background-color: #6d4c41;
}
input:checked + .slider:before {
  transform: translateX(24px);
}

/* ====== ALERT ====== */
.alert {
  padding: 12px 16px;
  border-radius: 8px;
  font-size: 14px;
  margin-bottom: 15px;
  border-left: 5px solid;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}
.alert-success {
  background: #f5f2f0;       /* coklat susu muda */
  border-left-color: #8d6e63; /* coklat tua */
  color: #4e342e;
}
.alert-error {
  background: #fbe9e7;        /* merah bata soft */
  border-left-color: #d84315; /* merah bata */
  color: #5d4037;
}
</style>

<div class="main-content">

  {{-- ALERT MESSAGES --}}
  @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-error">
      {{ session('error') }}
    </div>
  @endif

  {{-- MAINTENANCE SETTINGS --}}
  <div class="settings-card">
    <h3>🛠️ Maintenance</h3>
    <p class="description">Aktifkan mode maintenance untuk menghentikan sementara akses user saat sistem diperbarui.</p>

    <form action="{{ route('maintenance.toggle') }}" method="POST">
      @csrf

      <label>Status Maintenance</label>
      <label class="switch">
        <input type="checkbox" name="status" value="on" {{ $isDown ? 'checked' : '' }}>
        <span class="slider"></span>
      </label>

      <label for="pesan">Pesan Maintenance</label>
      <textarea id="pesan" name="pesan" rows="3">{{ $message ?? 'Sistem sedang dalam perawatan, kembali nanti.' }}</textarea>

      <button class="btn" style="margin-top:10px;">Simpan Pengaturan</button>
      <a href="/pengaturan" class="btn btn-outline" style="margin-top:10px;">Kembali</a>
    </form>
  </div>
</div>
