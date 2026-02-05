@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Edit Profil Desa</h1>

    <a href="/dashboard"
      class="text-sm text-blue-600 hover:underline">
      ← Kembali ke Dashboard
    </a>
  </div>

  <div class="bg-white rounded shadow p-6">
    <form method="POST" action="/admin/desa" class="space-y-5">
      @csrf

      <div>
        <label class="block text-sm font-medium mb-1">Nama Desa</label>
        <input
          name="nama_desa"
          value="{{ $desa->nama_desa ?? '' }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Kecamatan</label>
        <input
          name="kecamatan"
          value="{{ $desa->kecamatan ?? '' }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Kabupaten</label>
        <input
          name="kabupaten"
          value="{{ $desa->kabupaten ?? '' }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea
          name="deskripsi"
          rows="3"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">{{ $desa->deskripsi ?? '' }}</textarea>
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">Potensi Wisata</label>
        <input
          name="wisata"
          value="{{ $desa->wisata ?? '' }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      <div>
        <label class="block text-sm font-medium mb-1">UMKM</label>
        <input
          name="umkm"
          value="{{ $desa->umkm ?? '' }}"
          class="w-full border rounded px-3 py-2 focus:ring focus:border-blue-500">
      </div>

      <div class="flex gap-4 pt-4">
        <button
          class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
          Simpan
        </button>

        <a href="/dashboard"
          class="px-5 py-2 border rounded hover:bg-gray-50 transition">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection