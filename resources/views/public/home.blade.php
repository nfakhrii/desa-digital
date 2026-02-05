@extends('layouts.app')

@section('content')

{{-- HERO SECTION --}}
<section class="mb-16 text-center">
  <h1 class="text-3xl md:text-4xl font-bold mb-4">
    Sistem Informasi Desa Digital
  </h1>

  <p class="text-gray-600 max-w-2xl mx-auto mb-6">
    Layanan informasi dan pelayanan publik desa berbasis digital
    untuk transparansi dan kemudahan masyarakat.
  </p>

  <div class="flex justify-center gap-4">
    <a href="/login"
      class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
      Login
    </a>

    <a href="/surat/create"
      class="px-5 py-2 border rounded hover:bg-gray-50 transition">
      Ajukan Surat
    </a>
  </div>
</section>

{{-- PROFIL DESA --}}
<section class="mb-16">
  <h2 class="text-2xl font-bold mb-6 text-center">
    Profil Desa
  </h2>

  <div class="bg-white rounded shadow p-6 max-w-4xl mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div>
        <p class="text-sm text-gray-500">Nama Desa</p>
        <p class="font-semibold">{{ $desa->nama_desa ?? '-' }}</p>
      </div>

      <div>
        <p class="text-sm text-gray-500">Kecamatan</p>
        <p class="font-semibold">{{ $desa->kecamatan ?? '-' }}</p>
      </div>

      <div>
        <p class="text-sm text-gray-500">Kabupaten</p>
        <p class="font-semibold">{{ $desa->kabupaten ?? '-' }}</p>
      </div>
    </div>

    <div class="mt-6">
      <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
      <p class="text-gray-700">
        {{ $desa->deskripsi ?? 'Deskripsi desa belum tersedia.' }}
      </p>
    </div>
  </div>
</section>

{{-- POTENSI DESA --}}
<section class="mb-16">
  <h2 class="text-2xl font-bold mb-8 text-center">
    Potensi Desa
  </h2>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">

    {{-- Wisata --}}
    <div class="bg-white rounded shadow p-6">
      <h3 class="text-lg font-semibold mb-2">
        🌄 Potensi Wisata
      </h3>
      <p class="text-gray-700">
        {{ $desa->wisata ?? 'Data potensi wisata belum tersedia.' }}
      </p>
    </div>

    {{-- UMKM --}}
    <div class="bg-white rounded shadow p-6">
      <h3 class="text-lg font-semibold mb-2">
        🏪 Potensi UMKM
      </h3>
      <p class="text-gray-700">
        {{ $desa->umkm ?? 'Data potensi UMKM belum tersedia.' }}
      </p>
    </div>

  </div>
</section>

{{-- GALERI DESA --}}
<section class="mb-20">
  <h2 class="text-2xl font-bold mb-8 text-center">
    Galeri Desa
  </h2>

  @if($galeris->count())
  <div class="grid grid-cols-2 md:grid-cols-3 gap-4 max-w-5xl mx-auto">
    @foreach($galeris as $galeri)
    <div class="bg-white rounded shadow overflow-hidden">
      <img
        src="{{ asset('storage/' . $galeri->foto) }}"
        alt="Galeri Desa"
        class="w-full h-40 object-cover">
    </div>
    @endforeach
  </div>

  <div class="text-center mt-6">
    <a href="/galeri"
      class="inline-block px-5 py-2 border rounded hover:bg-gray-50 transition">
      Lihat Semua Galeri
    </a>
  </div>
  @else
  <p class="text-center text-gray-500">
    Belum ada foto galeri.
  </p>
  @endif
</section>

@endsection