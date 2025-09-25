@extends('layouts.app')

<style>
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f4f1ed;
    color: #3e2723;
}

.main-content {
    max-width: 1200px;
    margin: 30px auto;
    padding: 25px;
    background: #fff8f0;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

h2 {
    font-size: 26px;
    margin-bottom: 20px;
    font-weight: bold;
    color: #5d4037;
}

.table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 14px;
    background-color: #fff4ef;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.table th, .table td {
    border: 1px solid #d7ccc8;
    padding: 10px;
    text-align: center;
}

.table th {
    background-color: #6d4c41;
    color: #fff;
    text-transform: uppercase;
}

.table tbody tr:nth-child(even) {
    background-color: #fbe9e7;
}

.table tbody tr:hover {
    background-color: #efebe9;
}

.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    color: #fff;
}

.bg-success {
    background-color: #8d6e63;
}
</style>

<div class="main-content">
    <h2>📂 Arsip Surat Keluar</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Perihal</th>
                <th>Tujuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsip as $item)
            <tr>
                <td>{{ $item->nomor_surat }}</td>
                <td>{{ $item->tanggal_surat }}</td>
                <td>{{ $item->jenisSurat->nama_jenisSurat ?? '-' }}</td>
                <td>{{ $item->perihal }}</td>
                <td>{{ $item->tujuan_surat }}</td>
                <td><span class="badge bg-success">{{ $item->status }}</span></td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada surat di arsip</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
