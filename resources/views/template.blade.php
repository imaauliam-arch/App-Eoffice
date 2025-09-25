@extends('layouts.app')
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 8px; vertical-align: top; }
        .label { font-weight: bold; width: 200px; }
    </style>
</head>
<body>
    <h2>Detail Surat Keluar</h2>

    <table>
        <tr>
            <td class="label">Nomor Surat</td>
            <td>: {{ $surat->nomor_surat }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Surat</td>
            <td>: {{ $surat->tanggal_surat }}</td>
        </tr>
        <tr>
            <td class="label">Jenis Surat</td>
            <td>: {{ $surat->jenisSurat->nama_jenisSurat ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Perihal</td>
            <td>: {{ $surat->perihal }}</td>
        </tr>
        <tr>
            <td class="label">Tujuan</td>
            <td>: {{ $surat->tujuan_surat }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>: {{ $surat->status }}</td>
        </tr>
    </table>

    <br><br>
    <p style="text-align:right;">{{ now()->translatedFormat('d F Y') }}</p>
</body>

