@extends('layouts.app')

<style>
    body {
        font-family: Arial, sans-serif;
        background: #ffffffff;
    }
    .main-content {
        padding: 20px;
    }
    h2 {
        font-size: 22px;
        margin-bottom: 20px;
    }
    .tabs {
        display: flex;
        border-bottom: 1px solid #ccc;
        margin-bottom: 15px;
    }
    .tabs button {
        background: none;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        font-weight: bold;
        color: #555;
    }
    .tabs button.active {
        border-bottom: 2px solid #75471dff;
        color: #c0a36dff;
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #999;
        padding: 6px 10px;
        text-align: left;
    }
    th {
        background: #eee;
    }
    .empty {
        text-align: center;
        color: #777;
        padding: 10px;
    }
</style>

<div class="main-content">
    <h2>Daftar Data</h2>

    {{-- Tabs --}}
    <div class="tabs">
        <button onclick="openTab('pengguna')" id="defaultTab">Pengguna</button>
        <button onclick="openTab('jenisSurat')">Jenis Surat</button>
        <button onclick="openTab('tujuanSurat')">Tujuan Surat</button>
        <button onclick="openTab('proyek')">Proyek</button>
        <button onclick="openTab('dokumen')">Dokumen Tender</button>
        <button onclick="openTab('format')">Format Nomor Surat</button>
    </div>

    {{-- Master Pengguna --}}
    <div id="pengguna" class="tab-content">
        <h3>Master Pengguna</h3>
        <table>
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Departemen</th>
                    <th>Hak Akses</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengguna as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->nama_pengguna }}</td>
                        <td>{{ $row->jabatan }}</td>
                        <td>{{ $row->departemen }}</td>
                        <td>{{ $row->hak_akses }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Master Jenis Surat --}}
    <div id="jenisSurat" class="tab-content">
        <h3>Master Jenis Surat</h3>
        <table>
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Nama Jenis Surat</th>
                    <th>Nama Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jenisSurat as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->nama_jenisSurat }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Master Tujuan Surat --}}
    <div id="tujuanSurat" class="tab-content">
        <h3>Master Tujuan Surat</h3>
        <table>
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Nama Penerima</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tujuanSurat as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->nama_penerima }}</td>
                        <td>{{ $row->alamat }}</td>
                        <td>{{ $row->kontak }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Master Tender --}}
    <div id="proyek" class="tab-content">
        <h3>Master Tender</h3>
        <table>
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Jenis Proyek</th>
                    <th>Status Proyek</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proyek as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->jenis_proyek }}</td>
                        <td>{{ $row->status_proyek }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Master Dokumen Tender --}}
    <div id="dokumen" class="tab-content">
        <h3>Master Dokumen Tender</h3>
        <table>
            <thead>
                <tr>
                    <th>NO ID</th>
                    <th>Jenis Dokumen</th>
                    <th>Template Dokumen</th>
                    <th>Persyaratan Approval</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokumen as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->jenis_dokumen }}</td>
                        <td>{{ $row->template_dokumen }}</td>
                        <td>{{ $row->persyaratan_approval }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Master Format --}}
    <div id="format" class="tab-content">
        <h3>Master Format Nomor Surat</h3>
        <table>
            <thead>
                <tr>
                    <th>No ID</th>
                    <th>Format Penomoran</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($format as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->format_penomoran }}</td>
                        <td>{{ $row->created_at }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="empty">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function openTab(tabId) {
        let tabs = document.querySelectorAll('.tab-content');
        let buttons = document.querySelectorAll('.tabs button');
        tabs.forEach(tab => tab.classList.remove('active'));
        buttons.forEach(btn => btn.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        event.target.classList.add('active');
    }
    // buka default tab
    document.getElementById("defaultTab").click();
</script>
