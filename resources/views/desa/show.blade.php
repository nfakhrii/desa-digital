@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">
  <h1 class="text-2xl font-bold">Profil Desa</h1>

  <div class="bg-white rounded shadow p-6">
    <h2 class="font-semibold mb-3">Identitas</h2>
    <p>Nama Desa: <strong>{{ $desa->nama_desa ?? '-' }}</strong></p>
    <p>Kecamatan: {{ $desa->kecamatan ?? '-' }}</p>
    <p>Kabupaten: {{ $desa->kabupaten ?? '-' }}</p>
  </div>

  <div class="bg-white rounded shadow p-6">
    <h2 class="font-semibold mb-3">Deskripsi</h2>
    <p>{{ $desa->deskripsi ?? '-' }}</p>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-6">
      <h2 class="font-semibold mb-3">Potensi Wisata</h2>
      <p>{{ $desa->wisata ?? '-' }}</p>
    </div>

    <div class="bg-white rounded shadow p-6">
      <h2 class="font-semibold mb-3">UMKM</h2>
      <p>{{ $desa->umkm ?? '-' }}</p>
    </div>
  </div>
</div>
@endsection