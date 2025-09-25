@extends('layouts.app')

  <style>
     body {
    font-family: Arial, sans-serif;
    margin: 0; padding: 0;
    background: #f3eee9; /* krem muda */
  }

  /* --- Tabs style --- */
  .tabs {
    display: flex;
    border-bottom: 2px solid #d4b59e;
    margin: 0 20px;
  }

  .tabs button {
    background: none;
    border: none;
    padding: 12px 18px;
    cursor: pointer;
    font-weight: 600;
    color: #6b4226; /* coklat tua */
    transition: all 0.3s;
  }

  .tabs button:hover {
    color: #a47148; /* coklat lebih muda */
  }

  .tabs button.active {
    border-bottom: 3px solid #6b4226;
    color: #6b4226;
  }

  /* --- Content box --- */
  .tab-content {
      display: none;
      padding: 20px;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin: 20px;
  }

  .tab-content.active {
    display: block;
  }

  /* --- Form style --- */
  .form-group {
    margin-bottom: 15px;
  }

  label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    text-align: left;
    color: #6b4226;
  }

  input, select, textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #d4b59e;
    border-radius: 5px;
    box-sizing: border-box;
  }

  .btn {
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    background: #6b4226; /* coklat tua */
    margin-top: 10px;
    transition: 0.3s;
  }

  .btn:hover {
    background: #a47148; /* coklat muda */
  }

  .btn.reset {
    background: #b94a48; /* merah bata */
  }

  /* --- Popup sukses --- */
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
</head>
<body>
  @if(session('success_pengguna'))
    <div class="success-popup">{{ session('success_pengguna') }}</div>
  @endif

  @if(session('success_jenis'))
    <div class="success-popup">{{ session('success_jenis') }}</div>
  @endif

  @if(session('success_tujuan'))
    <div class="success-popup">{{ session('success_tujuan') }}</div>
  @endif

    @if(session('success_nomor'))
    <div class="success-popup">{{ session('success_nomor') }}</div>
  @endif

    @if(session('success_dokumen'))
    <div class="success-popup">{{ session('success_dokumen') }}</div>
  @endif

    @if(session('success_proyek'))
    <div class="success-popup">{{ session('success_proyek') }}</div>
  @endif



<div class="main-content">
   <h1>Daftar Data</h1>

  <div class="tabs">
    <button class="tablink active" onclick="openTab(event, 'pengguna')">Master Pengguna</button>
    <button class="tablink" onclick="openTab(event, 'jenis')">Master Jenis Surat</button>
    <button class="tablink" onclick="openTab(event, 'tujuan')">Master Tujuan Surat</button>
    <button class="tablink" onclick="openTab(event, 'nomor')">Master Format Nomor Surat</button>
    <button class="tablink" onclick="openTab(event, 'dokumen')">Master Dokumen Proyek</button>
    <button class="tablink" onclick="openTab(event, 'proyek')">Master Proyek</button>
  </div>

  <div id="pengguna" class="tab-content active">
    <h2>Master Pengguna</h2>

    <form action="{{ route('master-pengguna.store') }}" method="POST">
        @csrf
      <div class="form-group">
       <label>Nama Pengguna :</label>
        <input type="text" name="nama_pengguna" placeholder="Masukkan jabatan">
      </div>
      <div class="form-group">
       <label>Jabatan :</label>
        <input type="text" name="jabatan" placeholder="Masukkan jabatan">
      </div>
      <div class="form-group">
        <label>Departemen :</label>
            <input type="text" name="departemen" placeholder="Masukkan departemen">
      </div>
      <div class="form-group">
        <label>Hak Akses :</label>
            <select name="hak_akses">
                <option>-- Pilih Hak Akses --</option>
                <option>Admin</option>
                <option>Pembuat</option>
                <option>Pemeriksa</option>
                <option>Penandatangan</option>
            </select>
      </div>
      <button type="submit" class="btn">Simpan</button>
      <button type="reset" class="btn reset">Reset</button>
    </form>
  </div>

  
<div id="jenis" class="tab-content">
    <h2>Master Jenis Surat</h2>

    <form action="{{ route('master-jenis-surat.store') }}" method="POST">
        @csrf
      <div class="form-group">
        <label>Nama Jenis Surat :</label>
        <input type="text" name="Nama_jenisSurat" placeholder="contoh: Surat Permohonan, Surat Pemberitahuan">
      </div>
      <button type="submit" class="btn">Simpan</button>
      <button type="reset" class="btn reset">Reset</button>
    </form>
  </div>

  <div id="tujuan" class="tab-content">
    <h2>Master tujuan Surat</h2>
      <form action="{{ route('master-tujuan-surat.store') }}" method="POST">
        @csrf
      <div class="form-group">
        <label>Nama Penerima :</label>
        <input type="text" name="nama_penerima" placeholder="Masukkan nama penerima">
      </div>
      <div class="form-group">
        <label>Perusahaan/Instansi :</label>
        <input type="text" name="perusahaan" placeholder="Masukkan Nama Perusahaan/instansi">
      </div>
      <div class="form-group">
        <label>Alamat :</label>
        <input type="text" name="alamat" placeholder="Masukkan alamat">
      </div>
      <div class="form-group"> 
        <label>Kontak :</label>
        <input type="text" name="kontak" placeholder="Masukkan kontak">
      </div>
      <button type="submit" class="btn">Simpan</button>
      <button type="reset" class="btn reset">Reset</button>
    </form>
  </div>

  <div id="nomor" class="tab-content">
    <h2>Master Format Nomor Surat</h2>
      <form action="{{ route('master-format-nomor-surat.store') }}" method="POST">
        @csrf
      <div class="form-group">
        <label>Format Penomoran</label>
        <input type="text" name="format_penomoran" placeholder="Contoh: [Nomor Urut]/[Kode Departemen]/[Tahun]">
      </div>
      <button type="submit" class="btn">Simpan</button>
      <button type="reset" class="btn reset">Reset</button>
    </form>
  </div>

  <div id="dokumen" class="tab-content">
    <h2>Master Dokumen Tender</h2>
      <form action="{{ route('master-dokumen-tender.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
        <label>Jenis Dokumen</label>
        <input type="text" name="jenis_dokumen" placeholder="Masukkan template dokumen">
    </div>
    <div class="form-group">
        <label>Template Dokumen</label>
        <input type="file" name="template_dokumen" placeholder="Masukkan template dokumen">
    </div>
    <div class="form-group">
        <label>Persyaratan Approval</label>
        <input type="text" name="persyaratan_approval" placeholder="Masukkan persyaratan">
    </div>
    <button type="submit" class="btn">Simpan</button>
    <button type="reset" class="btn reset">Reset</button>
</form>
  </div>

  <div id="proyek" class="tab-content">
    <h2>Master Proyek</h2>
      <form action="{{ route('master-proyek.store') }}" method="POST">
        @csrf
       <div class="form-group">
      <label>Jenis Proyek</label>
        <input type="text" name="jenis_proyek" placeholder="Masukkan Jenis Proyek">
      </div>
      <div class="form-group">
        <label>Status Proyek</label>
            <input type="text" name="status_proyek" placeholder="Masukkan Jenis Proyek">
      </div>
      <button type="submit" class="btn">Simpan</button>
      <button type="reset" class="btn reset">Reset</button>
    </form>
  </div>
</div>

  <script>
    function openTab(evt, tabName) {
      let i, tabcontent, tablinks;
      tabcontent = document.getElementsByClassName("tab-content");
      for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
        tabcontent[i].classList.remove("active");
      }
      tablinks = document.getElementsByClassName("tablink");
      for (i = 0; i < tablinks.length; i++) {
        tablinks[i].classList.remove("active");
      }
      document.getElementById(tabName).style.display = "block";
      document.getElementById(tabName).classList.add("active");
      evt.currentTarget.classList.add("active");
    }

document.addEventListener("DOMContentLoaded", function() {
    const popups = document.querySelectorAll('.success-popup');
    popups.forEach(popup => {
        // Paksa reflow agar animasi jalan
        popup.offsetHeight; 
        popup.style.opacity = 1;

        // Hilangkan otomatis setelah 3.5 detik
        setTimeout(() => {
            popup.style.opacity = 0;
            setTimeout(() => popup.remove(), 500);
        }, 3500);
    });
});

  </script>

</body>
</html>
