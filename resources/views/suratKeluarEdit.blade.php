@extends('layouts.app')

<style>

  h3 {
    color: #4e342e;
    margin-bottom: 20px;
    font-size: 22px;
  }

  .form-group {
    margin-bottom: 18px;
  }

  label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #5d4037;
  }

  input[type="text"],
  input[type="date"],
  select,
  textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #a1887f;
    border-radius: 8px;
    font-size: 14px;
    background-color: #fdfcfb;
    transition: 0.3s;
  }

  input[type="text"]:focus,
  input[type="date"]:focus,
  select:focus,
  textarea:focus {
    outline: none;
    border-color: #6d4c41;
    box-shadow: 0 0 5px rgba(109, 76, 65, 0.4);
  }

  textarea {
    min-height: 100px;
    resize: vertical;
  }

  input[type="file"] {
    border: none;
    background: none;
    padding: 5px;
    font-size: 14px;
  }

  .form-group p {
    font-size: 13px;
    color: #6d4c41;
    margin-top: 6px;
  }

  button {
    background-color: #795548;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  button:hover {
    background-color: #5d4037;
  }
</style>


<div class="main-content">
  <form action="{{ route('surat-keluar.update', $surat->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <h3><center>Edit Surat Keluar</center></h3>

    <div class="form-group">
      <label for="jenis_surat">Jenis Surat *</label>
      <select id="jenis_surat" name="jenis_surat" required>
        @foreach($jenisSurat as $row)
            <option value="{{ $row->nama_jenisSurat }}" 
              {{ $surat->jenis_surat == $row->nama_jenisSurat ? 'selected' : '' }}>
              {{ $row->nama_jenisSurat }}
            </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="tanggal_surat">Tanggal Surat *</label>
      <input type="date" id="tanggal_surat" name="tanggal_surat" value="{{ $surat->tanggal_surat }}" required>
    </div>

    <div class="form-group">
      <label for="perihal">Perihal *</label>
      <input type="text" id="perihal" name="perihal" value="{{ $surat->perihal }}" required>
    </div>

    <div class="form-group">
      <label for="tujuan_surat">Tujuan Surat *</label>
      <input type="text" id="tujuan_surat" name="tujuan_surat" value="{{ $surat->tujuan_surat }}" required>
    </div>

    <div class="form-group">
      <label for="isi_surat">Isi Surat</label>
      <textarea id="isi_surat" name="isi_surat">{{ $surat->isi_surat }}</textarea>
    </div>

    <div class="form-group">
      <label for="lampiran">Lampiran</label>
      <input type="file" id="lampiran" name="lampiran">
      @if($surat->lampiran)
        <p>File lama: {{ $surat->lampiran }}</p>
      @endif
    </div>

    <div class="form-group">
      <button type="submit">Update Surat</button>
    </div>

    <div class="form-group">
  <a href="{{ route('surat-keluar.index') }}" 
     style="display:inline-block; background-color:#6d4c41; color:white; padding:10px 18px; border-radius:8px; text-decoration:none; font-size:15px; transition:background-color 0.3s ease;">
     Kembali
  </a>
  </form>
</div>
