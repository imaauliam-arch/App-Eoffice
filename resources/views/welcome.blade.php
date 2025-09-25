@extends('layouts.app')

<div class="main-content">
   <h1>Halo, {{ Auth::user()->name }} ({{ Auth::user()->role }})</h1>

   @if(isset($data) && $data->isNotEmpty())
      @foreach($data as $item)
          <div>
              <h2>{{ $item->judul }}</h2>
              <p>Status: {{ $item->status }}</p>
          </div>
      @endforeach
   @else
      <p>Tidak ada data untuk ditampilkan.</p>
   @endif

