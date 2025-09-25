@extends('layouts.app')

<style>
  body {
    font-family: Arial, sans-serif;
    padding: 40px;
    background: #fff;
  }

  h3 {
    font-size: 30px;
    margin-bottom: 1.5rem;
  }

  /* Status Badge */
  .status-badge {
    padding: 5px 10px;
    border-radius: 10px;
    color: black;
    font-size: 0.85em;
    display: inline-block;
  }
  .OnTrack { background-color: #28a745; }
  .AtRisk { background-color: #ffc107; color: #000; }
  .Delayed { background-color: #dc3545; }
  .Completed { background-color: #6c757d; }

  /* Progress bar */
  .progress {
    height: 6px;
    background-color: #e9ecef;
    border-radius: 5px;
    overflow: hidden;
  }
  .progress-bar {
    background-color: #fcdb94ff;
    height: 100%;
  }

  /* Tabel */
  table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
    margin-top: 1rem;
  }
  thead {
    background-color: #f8f9fa;
  }
  table th, table td {
    border: 1px solid #dee2e6;
    padding: 10px;
    vertical-align: middle;
  }

  /* Tombol umum */
  .btn {
    display: inline-block;
    font-size: 0.875rem;
    font-weight: 400;
    text-align: center;
    white-space: nowrap;
    vertical-align: middle;
    border: 1px solid transparent;
    padding: 5px 12px;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
  }
  .btn-primary {
    background-color: #44351eff;
    color: #fff;
  }
  .btn-primary:hover {
    background-color: #705736ff;
  }
  .btn-sm {
    padding: 3px 8px;
    font-size: 0.8rem;
  }

  /* Pagination */
  .pagination {
    list-style: none;
    display: flex;
    justify-content: center;
    padding-left: 0;
    margin-top: 1rem;
  }
  .pagination li {
    margin: 0 3px;
  }
  .pagination a {
    display: block;
    padding: 6px 12px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    color: #fcdb94ff;
  }
  .pagination .active a {
    background-color: #44351eff;
    color: #fff;
    border-color: #050505ff;
  }

  /* ===== Filter Row Flexbox ===== */
  .filter-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 1rem;
  }
  .filter-row select,
  .filter-row input {
    padding: 6px 8px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    width: 100%;
    box-sizing: border-box;
  }
  .filter-row button {
    background-color: #44351eff;
    color: #fff;
    border: none;
    border-radius: 4px;
    padding: 7px 10px;
    cursor: pointer;
    width: 100%;
  }

  /* Grid kolom mirip Bootstrap */
  .col-md-1 { flex: 0 0 8%; min-width: 80px; }
  .col-md-2 { flex: 0 0 16%; min-width: 150px; }
  .col-md-3 { flex: 0 0 24%; min-width: 200px; }

  @media (max-width: 768px) {
    .col-md-1, .col-md-2, .col-md-3 {
      flex: 0 0 100%;
    }
  }
</style>

<div class="main-content">
  <div class="container">
    <h3>Daftar Monitoring Proyek</h3>

    <!-- Filter (opsional, belum dynamic) -->
   <form method="GET" action="{{ route('masterTender.index') }}">
  <div class="row filter-row">
    <div class="col-md-2">
      <select name="status_proyek" class="form-select">
        <option value="">Semua Status</option>
        @foreach ($statuses as $status)
            <option value="{{ $status }}" {{ request('status_proyek') == $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-2">
      <select name="klien" class="form-select">
        <option value="">Semua Client</option>
        @foreach ($clients as $client)
            <option value="{{ $client }}" {{ request('klien') == $client ? 'selected' : '' }}>
                {{ $client }}
            </option>
        @endforeach
      </select>
    </div>

    <div class="col-md-2"><input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}"></div>
    <div class="col-md-2"><input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}"></div>
    <div class="col-md-3"><input type="text" name="search" placeholder="Cari proyek..." value="{{ request('search') }}"></div>
    <div class="col-md-1"><button type="submit" class="btn btn-primary">Filter</button></div>
  </div>
</form>

    <table>
      <thead>
        <tr>
          <th>No ID</th>
          <th>Nama Proyek</th>
          <th>Tanggal Proyek</th>
          <th>Deadline Proyek</th>
          <th>Client</th>
          <th>Status</th>
          <th>Syarat Terpenuhi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($masterTender as $item)
          <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->nama_tender }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tgl_mulai)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tgl_selesai)->format('d M Y') }}</td>
            <td>{{ $item->klien }}</td>
            <td>
              <span class="status-badge {{ str_replace(' ', '', $item->status_tender) }}">
                {{ $item->status_tender }}
              </span>
            </td>
            <td>
              {{ $item->syarat_terpenuhi ?? 0 }} / {{ $item->total_syarat ?? 0 }}
            </td>
            <td> 
                <a href="{{ route('masterTender.detail', $item->id) }}" class="btn btn-sm btn-primary">Detail</a>
                 <a href="{{ route('masterTender.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('masterTender.destroy', $item->id) }}" method="POST" style="display:inline-block;" 
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>

               @if($item->status_tender == 'Dokumen Lengkap')
                  <form action="{{ route('administrasi.kirim', $item->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-info">Kirim ke Penandatangan</button>
                  </form>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7">Tidak ada data proyek.</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <!-- Pagination -->
     <nav>
      {{ $masterTender->links() }}
    </nav>
  </div>
</div>
