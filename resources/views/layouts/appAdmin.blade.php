<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E - Office</title>
  <style>
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background-color: #faf6f1;
  color: #2d2d2d;
  margin: 0;
  padding: 0;
  display: flex;
}

.main-content {
    margin-left: 240px; /* biar tidak nabrak sidebar */
    padding: 20px;
    width: calc(100% - 240px);
    background: #faf6f1;
    min-height: 100vh;
}

/* === Sidebar === */
.sidebar {
  width: 240px;
  background: #3e2723;
  color: #fff;
  height: 100vh;
  padding: 20px;
  box-sizing: border-box;
  position: fixed;
  top: 0;
  left: 0;

  display: flex;
  flex-direction: column;
  overflow-y: auto; /* biar bisa discroll */
}

.sidebar h2 {
  font-size: 26px;
  margin-bottom: 25px;
  text-align: center;
}

.sidebar ul {
  list-style: none;
  padding: 0;
  margin: 0;
  flex-grow: 1; /* dorong logout ke bawah */
}

.sidebar ul li {
  margin: 15px 0;
}

.sidebar ul li a {
  color: #fff;
  text-decoration: none;
  display: block;
  padding: 10px;
  border-radius: 6px;
  transition: 0.3s;
}

.sidebar ul li a:hover {
  background: #5d4037;
}

/* === Logout Button === */
.logout-form { 
  margin-top: auto; 
}

.logout-form button { 
  width: 100%; 
  background: #5d4037; 
  color: #fff; 
  border: none; 
  padding: 12px; 
  border-radius: 8px; 
  font-size: 14px; 
  cursor: pointer; 
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px; /* jarak icon dan teks */
  transition: 0.3s; 
} 

.logout-form button:hover { 
  background: #8d6e63; 
}

/* === Main Content === */
.main-content {
  margin-left: 240px;
  padding: 20px;
  width: calc(100% - 240px);
  background: #faf6f1;
  min-height: 100vh;
}
  </style>
  <!-- Tambahkan ikon dari Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <h2>E - Office</h2>
    <ul>
      <li><a href="/welcome"><i class="fa fa-home"></i> Dashboard</a></li>
      <li><a href="/masterData"><i class="fa fa-database"></i> Input Data</a></li>
      <li><a href="/master"><i class="fa fa-list"></i> Daftar Data</a></li>
      <li><a href="{{ route('surat-keluar.index') }}"><i class="fa fa-envelope"></i> Surat Keluar</a></li>
      <li><a href="/Arsip"><i class="fa fa-archive"></i> Arsip</a></li>
      <li><a href="/monitoring"><i class="fa fa-tasks"></i> Monitoring Proyek</a></li>
      <li><a href="/laporan"><i class="fa fa-file-alt"></i> Laporan</a></li>
      <li><a href="/pengaturan"><i class="fa fa-cog"></i> Pengaturan</a></li>
    </ul>

    <!-- Tombol logout -->
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
      @csrf
      <button type="submit">
        <i class="fa fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>

  <div class="main-content">
    <h1>Selamat datang di E-Office</h1>
    <p>Konten utama ditampilkan di sini...</p>
  </div>
</body>
</html>
