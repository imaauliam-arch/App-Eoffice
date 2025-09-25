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
  overflow-y: auto; /* biar bisa discroll kalau panjang */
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
  gap: 8px; /* jarak icon dengan teks */
  transition: 0.3s; 
} 

.logout-form button:hover { 
  background: #8d6e63; 
}
  </style>
  <!-- Font Awesome untuk icon -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
  <div class="sidebar">
    <h2>E - Office</h2>
    <ul>
      <li><a href="/welcome"><i class="fa fa-home"></i> Dashboard</a></li>
      <li><a href="{{ route('surat-keluar.index') }}"><i class="fa fa-envelope"></i> Daftar Surat Keluar</a></li>
      <li><a href="{{ route('surat-keluar.create') }}"><i class="fa fa-plus-circle"></i> Buat Surat Keluar</a></li>
      <li><a href="/tmbahProyek"><i class="fa fa-briefcase"></i> Tambah Tender</a></li>
      <li><a href="/administrasi"><i class="fa fa-folder-open"></i> Administrasi Tender</a></li>
    </ul>

    <!-- Tombol logout -->
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
      @csrf
      <button type="submit">
        <i class="fa fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>
</body>
</html>
