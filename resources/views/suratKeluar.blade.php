@extends('layouts.app')
  <style>
    h2 { text-align: center; }
    form {
      max-width: 800px;
      margin: 50px auto;
      padding: 20px;
      border-radius: 10px;
    }
    .form-group { margin-bottom: 15px; }
    label {
      font-weight: bold;
      display: block;
      margin-bottom: 5px;
    }
    input[type="text"], input[type="date"], select, textarea {
      width: 100%;
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    textarea { min-height: 120px; }
    input[type="file"] { border: none; }
    button {
      padding: 10px 20px;
      background-color: #4CAF50;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover { background-color: #45a049; }

     .success-popup {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #6b4226;
    color: white;
    padding: 15px 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    z-index: 9999;
    opacity: 0;
    animation: slideDown 0.5s forwards, fadeOut 0.5s 3s forwards;
  }

  @keyframes slideDown {
      from { opacity: 0; top: 0; }
      to { opacity: 1; top: 20px; }
  }

  @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
  }
  </style>

@if(session('success'))
    <div class="success-popup">{{ session('success') }}</div>
  @endif

<div class="main-content">
  {{-- 🔹 arahkan ke route store --}}
  <form action="{{ route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <h3><center>Formulir Pembuatan Surat Keluar</center></h3>

    <div class="form-group">
        <label for="jenis_surat">Jenis Surat *</label>
        <select id="jenis_surat" name="jenis_surat" required>
            <option value="">-- Pilih Jenis Surat --</option>
            @foreach($jenisSurat as $row)
                <option value="{{ $row->id }}">{{ $row->nama_jenisSurat }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
      <label for="tanggal_surat">Tanggal Surat *</label>
      <input type="date" id="tanggal_surat" name="tanggal_surat" required>
    </div>

    <div class="form-group">
      <label for="perihal">Perihal *</label>
      <input type="text" id="perihal" name="perihal" placeholder="Masukkan perihal surat" required>
    </div>

    <div class="form-group">
      <label for="nomor_surat">Nomor Surat</label>
      <input type="text" id="nomor_surat" name="nomor_surat" placeholder="Akan dibuat otomatis setelah disetujui" readonly>
    </div>

    <h3>Informasi Tujuan</h3>

    <div class="form-group">
       <label for="tujuan_surat">Tujuan Surat *</label>
        <select id="tujuan_surat" name="tujuan_surat" required onchange="toggleInputTujuan()">
          <option value="">-- Pilih Tujuan Surat --</option>
          @foreach($tujuanSurat as $row)
              <option value="{{ $row->perusahaan  }}">{{ $row->perusahaan }}</option>
          @endforeach
          <option value="lainnya">Lainnya (input manual)</option>
        </select>
    </div>

    <div class="form-group" id="manual_tujuan" style="display:none;">
  <label for="tujuan_manual">Nama Perusahaan (Manual)</label>
  <input type="text" id="tujuan_manual" name="tujuan_manual" placeholder="Masukkan nama perusahaan">
    </div>

    <div class="form-group">
      <label for="isi_surat">Isi Surat</label>
      <textarea id="isi_surat" name="isi_surat" placeholder="Tulis isi surat di sini..."></textarea>
    </div>

    <div class="form-group">
      <label for="lampiran">Lampiran (jika ada)</label>
      <input type="file" id="lampiran" name="lampiran">
    </div>

    <div class="form-group">
      <button type="submit">Kirim Surat</button>
    </div>
  </form>
</div>

<script>
function toggleInputTujuan() {
    let select = document.getElementById('tujuan_surat');
    let manualInput = document.getElementById('manual_tujuan');

    if (select.value === 'lainnya') {
        manualInput.style.display = 'block';
        document.getElementById('tujuan_manual').required = true; // wajib isi kalau manual
    } else {
        manualInput.style.display = 'none';
        document.getElementById('tujuan_manual').required = false;
    }
}
</script>
