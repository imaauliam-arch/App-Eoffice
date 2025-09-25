@extends('layouts.app')
    <link rel="stylesheet" href="style.css">
<style>

.card h2 {
  font-size: 24px;
  margin-bottom: 35px;
  border-bottom: 1px solid #ffffff;
  padding-bottom: 20px;
}

.container {
  display: flex;
  justify-content: center;
  padding: 20px;
}

.card {
  width: 100%;
  max-width: 1100px; /* bisa diganti 1400px biar makin lebar */
  border-radius: 8px;
  padding: 30px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

/* === Label & Input === */
label {
  display: block;
  margin-top: 10px;
  font-weight: bold;
  margin-bottom: 5px;
  text-align: left;
}

input[type="text"],
input[type="date"],
select,
textarea {
  width: 100%;
  padding: 10px;
  box-sizing: border-box;
  border-radius: 5px;
  border: 1px solid #ccc;
  margin-top: 10px;
}

/* === Button & Button Group === */
button, .btn {
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  color: white;
  cursor: pointer;
  background-color: #004585;
}

button:hover {
  background-color: #45a049;
}

/* Button Group for Cards */
.btn-group {
  margin-top: 15px;
  display: flex;
  justify-content: space-between;
}

.btn.simpan {
  background-color: #004585;
}

.btn.batal {
  background-color: #d31f1f;
}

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
<body>
 @if(session('success_tender'))
    <div class="success-popup">{{ session('success_tender') }}</div>
  @endif

<div class="main-content">
    <div class="container">
        <div class="card">
            <h2>Tambah Proyek Baru</h2>
            <form action="{{ route('master-tender.store') }}" method="POST">
        @csrf
                <label>Nama Proyek :</label>
                <input type="text" name="nama_tender" placeholder="Masukkan Nama Proyek">

                <label>Klien/Pemilik Proyek :</label>
                <input type="text" name="klien" placeholder="Masukkan Nama Klien/Pemilik Proyek ">

                <label>Lokasi Proyek :</label>
                <input type="text" name="lokasi_tender" placeholder="Masukkan Lokasi">

                <label>Jenis Proyek :</label>
                <select name="jenis_tender">
                    <option value="">-- Pilih Jenis --</option>
                    @foreach($jenisProyek as $jenis)
                        <option value="{{ $jenis }}">{{ $jenis }}</option>
                    @endforeach
                </select>


                <label>Tanggal Mulai :</label>
                <input type="date" name="tgl_mulai" placeholder="Masukkan Tanggal Mulai">

                <label>Tanggal Selesai :</label>
                <input type="date" name="tgl_selesai" placeholder="Masukkan Tanggal Selesai">

                <label>Status Proyek :</label>
                <select name="status_tender">
                    <option value="">-- Pilih Status --</option>
                    @foreach($statusProyek as $status)
                        <option value="{{ $status }}">{{ $status }}</option>
                    @endforeach
                </select>

                <div class="btn-group">
                    <button type="submit" class="btn simpan">Simpan</button>
                    <button type="reset" class="btn batal">Batal</button>
                </div>
            </form>
</div>
</div>