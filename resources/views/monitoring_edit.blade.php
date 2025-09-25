@extends('layouts.app')

<style>
  .container {
    max-width: 700px;
    background: #fff;
    padding: 25px 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(62, 39, 35, 0.15);
    border: 1px solid #d7ccc8;
  }

  h3 {
    color: #4e342e; /* warm brown */
    margin-bottom: 25px;
    border-bottom: 2px solid #a1887f;
    padding-bottom: 10px;
    text-align: center;
    font-weight: 600;
  }

  .form-group {
    margin-bottom: 18px;
  }

  .form-group label {
    font-weight: 500;
    color: #5d4037;
    margin-bottom: 6px;
    display: block;
  }

  .form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #bcaaa4;
    border-radius: 8px;
    font-size: 14px;
    background: #fdfdfc;
    transition: all 0.3s ease;
  }

  .form-control:focus {
    border-color: #8d6e63;
    box-shadow: 0 0 0 0.2rem rgba(141, 110, 99, 0.25);
    outline: none;
  }

  .btn {
    padding: 8px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    transition: 0.3s ease-in-out;
  }

  .btn-success {
    background-color: #795548; /* brown */
    border: none;
    color: #fff;
  }

  .btn-success:hover {
    background-color: #5d4037;
  }

  .btn-secondary {
    background-color: #a1887f;
    border: none;
    color: #fff;
  }

  .btn-secondary:hover {
    background-color: #8d6e63;
  }
</style>

<div class="main-content">
<div class="container">
  <h3>Edit Tender</h3>

  <form action="{{ route('masterTender.update', $masterTender->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label>Nama Tender</label>
      <input type="text" name="nama_tender" class="form-control" 
             value="{{ old('nama_tender', $masterTender->nama_tender) }}" required>
    </div>

    <div class="form-group">
      <label>Klien</label>
      <input type="text" name="klien" class="form-control" 
             value="{{ old('klien', $masterTender->klien) }}" required>
    </div>

    <div class="form-group">
      <label>Lokasi Tender</label>
      <input type="text" name="lokasi_tender" class="form-control" 
             value="{{ old('lokasi_tender', $masterTender->lokasi_tender) }}" required>
    </div>

    <div class="form-group">
      <label>Jenis Tender</label>
      <input type="text" name="jenis_tender" class="form-control" 
             value="{{ old('jenis_tender', $masterTender->jenis_tender) }}" required>
    </div>

    <div class="form-group">
      <label>Tanggal Mulai</label>
      <input type="date" name="tgl_mulai" class="form-control" 
             value="{{ old('tgl_mulai', $masterTender->tgl_mulai) }}" required>
    </div>

    <div class="form-group">
      <label>Tanggal Selesai</label>
      <input type="date" name="tgl_selesai" class="form-control" 
             value="{{ old('tgl_selesai', $masterTender->tgl_selesai) }}" required>
    </div>

    <div class="form-group">
      <label>Status Tender</label>
      <input type="text" name="status_tender" class="form-control" 
             value="{{ old('status_tender', $masterTender->status_tender) }}" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('masterTender.index') }}" class="btn btn-secondary">Batal</a>
  </form>
</div>
</div>
