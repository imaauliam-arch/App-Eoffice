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
      background: linear-gradient(180deg, #3e2723, #5d4037);
      color: #fff;
      min-height: 100vh;
      padding: 20px;
      box-sizing: border-box;
      position: fixed;
      top: 0;
      left: 0;
      display: flex;
      flex-direction: column;
    }

    .sidebar h2 {
      font-size: 26px;
      margin-bottom: 25px;
      text-align: center;
      letter-spacing: 1px;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
      margin: 0;
      flex-grow: 1;
    }

    .sidebar ul li {
      margin: 12px 0;
    }

    .sidebar ul li a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 10px 14px;
      border-radius: 8px;
      transition: all 0.3s;
      font-size: 15px;
    }

    .sidebar ul li a:hover {
      background: rgba(255, 255, 255, 0.15);
      transform: translateX(5px);
    }

    /* === Logout Button === */
    .logout-form {
      margin-top: auto;
      text-align: center;
    }

    .logout-form button {
      width: 100%;
      background: #8d6e63;
      color: #fff;
      border: none;
      padding: 12px;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: 0.3s;
    }

    .logout-form button:hover {
      background: #a1887f;
    }

    /* === Main Content === */
    .main-content {
      margin-left: 240px;
      padding: 25px;
      width: calc(100% - 240px);
      min-height: 100vh;
      background: #faf6f1;
    }

    .main-content h1 {
      font-size: 24px;
      color: #3e2723;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h2>E - Office</h2>
    <ul>
      <li><a href="/welcome">📊 Dashboard</a></li>
      <li><a href="{{ route('surat-keluar.index') }}">📄 Daftar Surat Keluar</a></li>
      <li><a href="/Arsip">🗂 Arsip</a></li>
      <li><a href="/monitoring">📌 Monitoring Proyek</a></li>
      <li><a href="/laporan">📑 Laporan</a></li>
    </ul>
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
      @csrf
      <button type="submit">🚪 Logout</button>
    </form>
  </div>

  <div class="main-content">
    <h1>Selamat Datang di E - Office</h1>
    <p>Silakan pilih menu di sidebar untuk mulai bekerja.</p>
  </div>
</body>
</html>
